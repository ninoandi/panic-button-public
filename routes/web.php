<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\PanicController;
use App\Http\Controllers\Admin\PanicReportController;


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| DEFAULT DASHBOARD
|--------------------------------------------------------------------------
|
| Setelah login, Breeze biasanya mengarahkan user ke /dashboard.
| Di sini kita cek role dan arahkan ke dashboard masing-masing.
|
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        $role = auth()->user()->role;

        return match ($role) {

            'admin' => redirect()->route('admin.dashboard'),

            'petugas' => redirect()->route('petugas.dashboard'),

            'user' => redirect()->route('user.dashboard'),

            default => abort(
                403,
                'Role pengguna tidak valid.'
            ),

        };

    })->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');
        
         /*
        |--------------------------------------------------------------------------
        | PANIC REPORT
        |--------------------------------------------------------------------------
        */

        Route::get('/panic', [
            PanicReportController::class,
            'index'
        ])->name('panic.index');

        Route::get('/panic/{panicReport}', [
            PanicReportController::class,
            'show'
        ])->name('panic.show');

    });


/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [
            PetugasDashboardController::class,
            'index'
        ])->name('dashboard');

    });


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        Route::get('/dashboard', [
            UserDashboardController::class,
            'index'
        ])->name('dashboard');

    });


/*
|--------------------------------------------------------------------------
| PANIC BUTTON
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'user'])
    ->prefix('panic')
    ->name('panic.')
    ->group(function () {

        Route::get('/', [
            PanicController::class,
            'create'
        ])->name('create');

        Route::post('/', [
            PanicController::class,
            'store'
        ])->name('store');

        Route::get('/success', [
            PanicController::class,
            'success'
        ])->name('success');

    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';