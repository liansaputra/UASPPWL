<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DroneController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RentalController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH (GUEST)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'registerView'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

        // MASTER DATA
        Route::resource('categories', CategoryController::class);
        Route::resource('drones', DroneController::class);

        // TRANSAKSI
        Route::get('/rentals', [RentalController::class, 'adminIndex'])
            ->name('admin.rentals.index');

        Route::patch('/rentals/{rental}/status', [RentalController::class, 'updateStatus'])
            ->name('admin.rentals.updateStatus');

        // ✅ REPORT (INI YANG KAMU BUTUH)
        Route::get('/report', [RentalController::class, 'report'])
            ->name('admin.rentals.report');
    });

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/
Route::prefix('user')
    ->middleware(['auth', 'role:user'])
    ->group(function () {

        Route::get('/dashboard', [UserController::class, 'index'])
            ->name('user.dashboard');

        Route::get('/drone/{id}', [UserController::class, 'show'])
            ->name('user.drone.detail');

        Route::post('/rent/{drone_id}', [RentalController::class, 'store'])
            ->name('user.rent.store');

        Route::get('/my-rentals', [RentalController::class, 'userIndex'])
            ->name('user.rentals.index');

        Route::post('/my-rentals/{rental}/payment', [RentalController::class, 'uploadPayment'])
            ->name('user.rentals.payment');

        Route::get('/my-rentals/{id}/invoice', [RentalController::class, 'downloadInvoice'])
            ->name('user.rentals.invoice');
    });
