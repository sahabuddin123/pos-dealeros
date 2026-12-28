<?php

use App\Http\Controllers\Api\Mobile\V1\AuthController as MobileV1AuthController;
use App\Http\Controllers\Api\Mobile\V1\HomeController as MobileV1HomeController;
use App\Http\Controllers\Api\Mobile\V1\SyncController as MobileV1SyncController;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('mobile/v1')->group(function () {
    Route::get('/auth-config', [MobileV1AuthController::class, 'authConfig']);
    Route::get('/turnstile-widget', [MobileV1AuthController::class, 'turnstileWidget']);
    Route::post('/login', [MobileV1AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [MobileV1AuthController::class, 'logout']);
        Route::get('/me', [MobileV1AuthController::class, 'me']);

        Route::post('/business-type', [MobileV1HomeController::class, 'updateBusinessType']);
        Route::post('/home-tiles', [MobileV1HomeController::class, 'updateHomeTiles']);
        Route::get('/home/kpis', [MobileV1HomeController::class, 'kpis']);

        Route::get('/products/sync', [MobileV1SyncController::class, 'products']);
        Route::get('/customers/sync', [MobileV1SyncController::class, 'customers']);

        Route::post('/pin/verify', [MobileV1AuthController::class, 'verifyPin'])->middleware('throttle:10,1');
        Route::post('/pin/set', [MobileV1AuthController::class, 'setPin']);
    });
});
