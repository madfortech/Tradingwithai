<?php

namespace App\Http\Controllers;

use App\Models\PaperTrade;
use App\Models\PaperTradingAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaperTradingController extends Controller
{
    private const NIFTY_MARKET_TIMEZONE = 'Asia/Kolkata';
    private const NIFTY_MARKET_OPEN = '09:15:00';
    private const NIFTY_MARKET_CLOSE = '15:30:00';

    private function isNiftyOption(array $data): bool
    {
        $instrument = strtoupper(
            trim(
                (string) ($data['instrument'] ?? '')
            )
        );

        return in_array(
            $instrument,
            ['NIFTY CE', 'NIFTY PE'],
            true
        );
    }

    // 
    private function isNiftyMarketOpen(): bool
    {
        $now = now(
            self::NIFTY_MARKET_TIMEZONE
        );

        if ($now->isWeekend()) {
            return false;
        }

        $time =
            $now->format('H:i:s');

        return $time >= self::NIFTY_MARKET_OPEN
            && $time < self::NIFTY_MARKET_CLOSE;
    }
    // 

    /**
     * Futures me poori notional (price x qty) block nahi hoti, sirf margin.
     * Options (CE/PE) me pehle jaisa full premium block hota hai.
     * NOTE: front-end ke FUT_MARGIN_PCT (futures.js / paper-trade-buttons.js) se same rakho.
     */
    private const FUT_MARGIN_PERCENT = 12;

    private function marginFor(string $instrument, float $value): float
    {
        $isFut = str_ends_with(strtoupper(trim($instrument)), 'FUT');

        return round(
            $isFut ? $value * self::FUT_MARGIN_PERCENT / 100 : $value,
            2
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Paper Trading Page
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $account = PaperTradingAccount::firstOrCreate(
            ['user_id' => $request->user()->id],
            [
                'initial_balance'   => 500000,
                'available_balance' => 500000,
                'used_balance'      => 0,
                'realised_pnl'      => 0,
            ]
        );

        $year = (int) $request->input('year', now()->year);

        $trades = PaperTrade::where('user_id', $request->user()->id)
            ->whereYear('created_at', $year)
            ->latest()
            ->get();

        return view('paper-trading', compact(
            'account',
            'trades',
            'year'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    private function getAccount($userId): PaperTradingAccount
    {
        return PaperTradingAccount::firstOrCreate(
            ['user_id' => $userId],
            [
                'initial_balance'   => 500000,
                'available_balance' => 500000,
                'used_balance'      => 0,
                'realised_pnl'      => 0,
            ]
        );
    }

    private function accountPayload(PaperTradingAccount $account): array
    {
        return [
            'available_balance' => (float) $account->available_balance,
            'used_balance'      => (float) $account->used_balance,
            'realised_pnl'      => (float) $account->realised_pnl,
        ];
    }

    private function findOpenTrade($userId, array $data, string $side): ?PaperTrade
    {
        return PaperTrade::where('user_id', $userId)
            ->where('instrument', $data['instrument'])
            ->where('symbol', $data['symbol'])
            ->where('status', 'OPEN')
            ->where('side', $side)
            ->latest('id')
            ->first();
    }

    /**
     * Open a NEW position (long = BUY first, short = SELL first).
     * Margin blocked = entry price x qty (same as before).
     */
    private function openPosition($user, array $data, string $side)
    {
        $requiredAmount = $this->marginFor(
            $data['instrument'],
            (float) $data['price'] * (int) $data['qty']
        );

        // A short (SELL first) blocks the broker margin (SPAN + exposure).
        // Never block less than the premium. No margin sent -> old behaviour.
        if ($side === 'SELL' && isset($data['margin'])) {
            $requiredAmount = max($requiredAmount, round((float) $data['margin'], 2));
        }

        $result = DB::transaction(function () use ($user, $data, $side, $requiredAmount) {
            $account = PaperTradingAccount::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if ((float) $account->available_balance < $requiredAmount) {
                return ['error' => [
                    'status'    => false,
                    'message'   => 'Insufficient paper trading balance.',
                    'required'  => $requiredAmount,
                    'available' => (float) $account->available_balance,
                ]];
            }

            $account->available_balance -= $requiredAmount;
            $account->used_balance      += $requiredAmount;
            $account->save();

            $trade = PaperTrade::create([
                'user_id'      => $user->id,
                'instrument'   => $data['instrument'],
                'symbol'       => $data['symbol'],
                'exchange'     => $data['exchange'] ?? null,
                'token'        => $data['token'] ?? null,
                'side'         => $side,
                'qty'          => $data['qty'],
                'margin_blocked' => $requiredAmount,
                'buy_avg'      => $side === 'BUY'  ? $data['price'] : null,
                'buy_date'     => $side === 'BUY'  ? now() : null,
                'sell_avg'     => $side === 'SELL' ? $data['price'] : null,
                'sell_date'    => $side === 'SELL' ? now() : null,
                'realised_pnl' => 0,
                'status'       => 'OPEN',
            ]);

            return ['trade' => $trade, 'account' => $account];
        });

        if (isset($result['error'])) {
            return response()->json($result['error'], 422);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Paper ' . $side . ' executed successfully.',
            'trade'   => $result['trade'],
            'account' => $this->accountPayload($result['account']),
        ]);
    }

    /**
     * Close an OPEN position at $price.
     *  - long  (side BUY)  -> closed by a SELL at bid
     *  - short (side SELL) -> closed by a BUY  at ask
     */
    private function closePosition($user, PaperTrade $trade, float $price, string $message)
    {
        $account = DB::transaction(function () use ($user, $trade, $price) {
            $account = PaperTradingAccount::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            $qty = (int) $trade->qty;

            if ($trade->side === 'BUY') {
                $entryValue  = (float) $trade->buy_avg * $qty;
                $exitValue   = $price * $qty;
                $realisedPnl = $exitValue - $entryValue;

                $trade->sell_avg  = $price;
                $trade->sell_date = now();
            } else {
                $entryValue  = (float) $trade->sell_avg * $qty;
                $exitValue   = $price * $qty;
                $realisedPnl = $entryValue - $exitValue;

                $trade->buy_avg  = $price;
                $trade->buy_date = now();
            }

            $trade->realised_pnl = $realisedPnl;
            $trade->status       = 'CLOSED';
            $trade->save();

            // blocked margin (entry value) is released + pnl is settled
            // Old trades have no margin_blocked, so they keep the old rule.
            $blocked = $trade->margin_blocked !== null
                ? (float) $trade->margin_blocked
                : $this->marginFor($trade->instrument, $entryValue);

            $account->available_balance += $blocked + $realisedPnl;
            $account->used_balance      -= $blocked;
            $account->realised_pnl      += $realisedPnl;
            $account->save();

            return $account;
        });

        return response()->json([
            'status'  => true,
            'message' => $message,
            'trade'   => $trade->fresh(),
            'account' => $this->accountPayload($account),
        ]);
    }

    private function apiUserOrFail(Request $request)
    {
        return $request->attributes->get('apiUser');
    }

    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'instrument' => ['required', 'string', 'max:100'],
            'symbol'     => ['required', 'string', 'max:100'],
            'exchange'   => ['nullable', 'string', 'max:20'],
            'token'      => ['nullable', 'string', 'max:100'],
            'qty'        => ['required', 'integer', 'min:1'],
            'price'      => ['required', 'numeric', 'gt:0'],
            // Broker margin sent by the Python app for SELL (short) orders.
            'margin'     => ['nullable', 'numeric', 'gt:0'],
        ]);
    }

    private function noUser()
    {
        return response()->json([
            'status'  => false,
            'message' => 'API user not found.',
        ], 401);
    }


    /*
    |--------------------------------------------------------------------------
    | BUY  (price = live ASK from frontend)
    |   - open SHORT exists  -> BUY covers the short
    |   - otherwise          -> opens a new LONG
    |--------------------------------------------------------------------------
    */

    public function buy(Request $request)
    {
        $data = $this->validateOrder($request);
        $user = $this->apiUserOrFail($request);

        // 
        if (!$user) {
            return $this->noUser();
        }

        if (
            $this->isNiftyOption($data) &&
            !$this->isNiftyMarketOpen()
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'NIFTY BUY is disabled outside market hours (09:15-15:30 IST).',
            ], 403);
        }

        $this->getAccount($user->id);

        $short = $this->findOpenTrade(
            $user->id,
            $data,
            'SELL'
        );
        // 

        if ($short) {
            if ((int) $data['qty'] !== (int) $short->qty) {
                return response()->json([
                    'status'  => false,
                    'message' => 'BUY quantity must match the open short position quantity (' . $short->qty . ').',
                ], 422);
            }

            return $this->closePosition(
                $user,
                $short,
                (float) $data['price'],
                'Paper short position covered successfully.'
            );
        }

        return $this->openPosition($user, $data, 'BUY');
    }


    /*
    |--------------------------------------------------------------------------
    | SELL  (price = live BID from frontend)
    |   - open LONG exists   -> SELL closes the long
    |   - otherwise          -> opens a new SHORT (sell first)
    |--------------------------------------------------------------------------
    */

    public function sell(Request $request)
    {
        $data = $this->validateOrder($request);
        $user = $this->apiUserOrFail($request);

        if (
            $this->isNiftyOption($data) &&
            !$this->isNiftyMarketOpen()
        ) {
            return response()->json([
                'status'  => false,
                'message' => 'NIFTY SELL is disabled outside market hours (09:15-15:30 IST).',
            ], 403);
        }

        if (!$user) {
            return $this->noUser();
        }

        $this->getAccount($user->id);

        $long = $this->findOpenTrade($user->id, $data, 'BUY');

        if ($long) {
            if ((int) $data['qty'] !== (int) $long->qty) {
                return response()->json([
                    'status'  => false,
                    'message' => 'SELL quantity must match the open position quantity (' . $long->qty . ').',
                ], 422);
            }

            return $this->closePosition(
                $user,
                $long,
                (float) $data['price'],
                'Paper SELL executed successfully.'
            );
        }

        return $this->openPosition($user, $data, 'SELL');
    }


    /*
    |--------------------------------------------------------------------------
    | EXIT  (works for both long and short)
    |   long  -> exit price should be live BID
    |   short -> exit price should be live ASK
    |--------------------------------------------------------------------------
    */

    public function exit(Request $request)
    {
        $data = $request->validate([
            'instrument' => ['required', 'string', 'max:100'],
            'symbol'     => ['required', 'string', 'max:100'],
            'exchange'   => ['nullable', 'string', 'max:20'],
            'token'      => ['nullable', 'string', 'max:100'],
            'price'      => ['required', 'numeric', 'gt:0'],
        ]);

        $user = $this->apiUserOrFail($request);

        if (!$user) {
            return $this->noUser();
        }

        $trade = PaperTrade::where('user_id', $user->id)
            ->where('instrument', $data['instrument'])
            ->where('symbol', $data['symbol'])
            ->where('status', 'OPEN')
            ->latest('id')
            ->first();

        if (!$trade) {
            return response()->json([
                'status'  => false,
                'message' => 'No open paper position found.',
            ], 404);
        }

        return $this->closePosition(
            $user,
            $trade,
            (float) $data['price'],
            'Paper position exited successfully.'
        );
    }


    public function account(Request $request)
    {
        $user = $request->attributes->get('apiUser');

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'API user not found.',
            ], 401);
        }

        $account = PaperTradingAccount::firstOrCreate(
            ['user_id' => $user->id],
            [
                'initial_balance'   => 500000,
                'available_balance' => 500000,
                'used_balance'      => 0,
                'realised_pnl'      => 0,
            ]
        );

        return response()->json([
            'status' => true,
            'account' => [
                'available_balance' => (float) $account->available_balance,
                'used_balance'      => (float) $account->used_balance,
                'realised_pnl'      => (float) $account->realised_pnl,
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | ORDERS
    |--------------------------------------------------------------------------
    */

    public function orders(Request $request)
    {
        $user = $request->attributes->get('apiUser');

        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'API user not found.',
            ], 401);
        }

        $trades = PaperTrade::where('user_id', $user->id)
            ->latest('id')
            ->get();

        return response()->json([
            'status' => true,
            'orders' => $trades,
        ]);
    }
}