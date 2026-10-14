<?php

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PythonAuthController;
use App\Http\Controllers\HoldRecordController;
use App\Http\Controllers\Api\GapRecordController;
use App\Http\Controllers\Admin\AiProviderSettingController;
use App\Http\Controllers\PaperTradingController;
use App\Http\Controllers\ScalpingController;
use App\Http\Controllers\StrikeHoldController;
/*
|--------------------------------------------------------------------------
| Public Legal Pages
|--------------------------------------------------------------------------
*/

Route::get('/pages/{slug}', function ($slug) {

    $page = Page::where('slug', $slug)
        ->where('is_published', true)
        ->first();

    if (!$page) {
        return response()->json([
            'status' => false,
            'message' => 'Page not found',
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => [
            'title' => $page->title,
            'slug' => $page->slug,
            'content' => $page->content,
        ],
    ]);
});


/*
|--------------------------------------------------------------------------
| Python Authentication
|--------------------------------------------------------------------------
*/

// One-time code exchange
Route::post(
    '/auth/exchange',
    [PythonAuthController::class, 'exchange']
);


// Verify Python API authentication
Route::middleware('authenticate.api.key')->get(
    '/auth/me',
    function (Request $request) {

        $user = $request->get('apiUser');

        if (!$user) {
            return response()->json([
                'status' => false,
                'authenticated' => false,
            ], 401);
        }

        return response()->json([
            'status' => true,
            'authenticated' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
);

Route::middleware('authenticate.api.key')->get(
    '/ai/provider-settings',
    [AiProviderSettingController::class, 'apiSettings']
);


/*
|--------------------------------------------------------------------------
| AI Provider Settings
|--------------------------------------------------------------------------
*/

Route::middleware('authenticate.api.key')->get(
    '/ai/provider-settings',
    [AiProviderSettingController::class, 'apiSettings']
);

Route::middleware(\App\Http\Middleware\PythonInternalToken::class)->get(
    '/ai/python-settings',
    [AiProviderSettingController::class, 'pythonSettings']
);

Route::get('/hold-records', [HoldRecordController::class, 'index']);
Route::post('/hold-records', [HoldRecordController::class, 'store']);
Route::get('/hold-records/{holdRecord}', [HoldRecordController::class, 'show']);
Route::put('/hold-records/{holdRecord}', [HoldRecordController::class, 'update']);


Route::get('/gap-records', [GapRecordController::class, 'index']);
Route::post('/gap-records', [GapRecordController::class, 'store']);
Route::get('/gap-records/{gapRecord}', [GapRecordController::class, 'show']);
Route::put('/gap-records/{gapRecord}', [GapRecordController::class, 'update']);

Route::middleware('authenticate.api.key')->prefix('paper-trading')->group(function () {
    Route::post('/buy', [PaperTradingController::class, 'buy']);
    Route::post('/sell', [PaperTradingController::class, 'sell']);
    Route::post('/exit', [PaperTradingController::class, 'exit']);
    Route::get('/account', [PaperTradingController::class, 'account']);
    Route::get('/orders', [PaperTradingController::class, 'orders']);
});


/*
|--------------------------------------------------------------------------
| Scalping Routes
|--------------------------------------------------------------------------
*/


Route::middleware('authenticate.api.key')
    ->prefix('scalping')
    ->group(function () {

        Route::post('/', [ScalpingController::class, 'store']);

        Route::patch('/{id}/result', [
            ScalpingController::class,
            'updateResult'
        ]);

});

Route::post('/strikehold', [StrikeHoldController::class, 'store']);

Route::patch('/strikehold/{id}/result', [
    StrikeHoldController::class,
    'updateResult'
]);


Route::get('/strikehold/active', [
    StrikeHoldController::class,
    'active'
]);

Route::get('/strikehold', [
    StrikeHoldController::class,
    'index'
]);