<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\Admin\DeviceController;


/*
|--------------------------------------------------------------------------
| IoT Test
|--------------------------------------------------------------------------
*/

Route::get('/', [TestController::class, 'index'])
    ->name('iot.test');

Route::post('/on', [TestController::class, 'on'])
    ->name('iot.on');

Route::post('/off', [TestController::class, 'off'])
    ->name('iot.off');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');

        Route::view('/panic', 'admin.panic.index')
            ->name('panic');

        Route::view('/panic/detail', 'admin.panic.detail')
            ->name('panic.detail');

        Route::view('/devices', 'admin.devices.index')
            ->name('devices');

        Route::view('/devices/detail', 'admin.devices.detail')
            ->name('device.detail');

        Route::view('/devices/wifi', 'admin.devices.wifi')
            ->name('device.wifi');

        Route::view('/maintenance', 'admin.maintenance.index')
            ->name('maintenance');

    });

    Route::prefix('admin')->group(function () {

    Route::get(
        '/devices/{device}',
        [DeviceController::class, 'detail']
    )->name('admin.device.detail');

    Route::get(
        '/devices/{device}/edit',
        [DeviceController::class, 'edit']
    )->name('admin.device.edit');

    Route::put(
        '/devices/{device}',
        [DeviceController::class, 'update']
    )->name('admin.device.update');

});


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::prefix('user')
    ->name('user.')
    ->group(function () {

        Route::view('/dashboard', 'user.dashboard')
            ->name('dashboard');

        Route::view('/tracking', 'user.tracking')
            ->name('tracking');

    });