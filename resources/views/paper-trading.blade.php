<x-app-layout>
 
    @include('sidebar.side')

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" alignt="start">
            <flux:profile name="{{ Auth::user()->name }}"  />

            <flux:menu>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item icon="arrow-right-start-on-rectangle" :href="route('logout')"
                        onclick="event.preventDefault();
                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    <flux:main>
        <flux:heading size="xl" level="1">
             Paper Trading
        </flux:heading>

        
        <flux:separator variant="subtle" />

        <div class="lg:grid grid-cols-2 gap-4">
            <div class="max-w-sm">
                <div class="max-w-sm rounded overflow-hidden shadow-lg mt-4">

                    <div class="px-6 py-4">
                        <div class="font-bold text-xl mb-2">
                            Profit & Loss
                        </div>
                    </div>

                    <div class="px-6 py-4">
                        <span class="inline-block rounded-full px-3 py-1 text-sm font-semibold mr-2">
                            <flux:button type="button" variant="primary">
                                Equity
                            </flux:button>
                        </span>
                    </div>

                    <div class="px-6 py-4">

                        <p class="text-grey-600 text-base mb-2">
                            Choose year
                        </p>

                        <form method="GET" action="{{ route('paper-trading.index') }}">

                            <flux:select
                                name="year"
                                placeholder="Choose year..."
                            >
                                @for($year = now()->year; $year >= now()->year - 5; $year--)
                                    <flux:select.option
                                        value="{{ $year }}"
                                        :selected="request('year', now()->year) == $year"
                                    >
                                        {{ $year }}
                                    </flux:select.option>
                                @endfor
                            </flux:select>

                            <div class="mt-4">
                                <flux:button type="submit" variant="primary">
                                    View
                                </flux:button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>
            <!-- ... -->
            <div class="py-4">
                <flux:card>
                    <flux:heading size="lg">Available Balance</flux:heading>

                    <flux:text class="mt-2 mb-4">
                        Current: ₹{{ number_format($account->available_balance, 2) }}<br>

                        @if($account->realised_pnl >= 0)
                            Profit: ₹{{ number_format($account->realised_pnl, 2) }}
                        @else
                            Loss: ₹{{ number_format(abs($account->realised_pnl), 2) }}
                        @endif
                    </flux:text>
                </flux:card>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 py-4">
           
             <div>
                <flux:table>

                    <flux:table.columns>
                        <flux:table.column>Instrument</flux:table.column>
                        <flux:table.column>Symbol</flux:table.column>
                        <flux:table.column>Side</flux:table.column>
                        <flux:table.column>Qty</flux:table.column>
                        <flux:table.column>Buy Avg</flux:table.column>
                        <flux:table.column>Buy Date</flux:table.column>
                        <flux:table.column>Sell Avg</flux:table.column>
                        <flux:table.column>Sell Date</flux:table.column>
                        <flux:table.column>Realised P&L</flux:table.column>
                        <flux:table.column>Status</flux:table.column>
                    </flux:table.columns>

                    <flux:table.rows>

                        @forelse($trades as $trade)

                            <flux:table.row>

                                <flux:table.cell>
                                    {{ $trade->instrument }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->symbol }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->side }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->qty }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->buy_avg !== null ? '₹' . number_format($trade->buy_avg, 2) : '--' }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->buy_date ? $trade->buy_date->format('d-m-Y H:i:s') : '--' }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->sell_avg !== null ? '₹' . number_format($trade->sell_avg, 2) : '--' }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->sell_date ? $trade->sell_date->format('d-m-Y H:i:s') : '--' }}
                                </flux:table.cell>

                                <flux:table.cell>
                                    @if($trade->realised_pnl >= 0)
                                        <span class="text-green-400">
                                            ₹{{ number_format($trade->realised_pnl, 2) }}
                                        </span>
                                    @else
                                        <span class="text-red-400">
                                            -₹{{ number_format(abs($trade->realised_pnl), 2) }}
                                        </span>
                                    @endif
                                </flux:table.cell>

                                <flux:table.cell>
                                    {{ $trade->status }}
                                </flux:table.cell>

                            </flux:table.row>

                        @empty

                            <flux:table.row>
                                <flux:table.cell colspan="10">
                                    No paper trades found.
                                </flux:table.cell>
                            </flux:table.row>

                        @endforelse

                    </flux:table.rows>

                </flux:table>
            </div>
        </div>
        
    </flux:main>
 
</x-app-layout>


