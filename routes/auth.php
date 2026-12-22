<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {


    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

});

//logout route lewat url langsung akan diarahkan ke halaman login
Route::get('/logout', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // Logout route that accepts both GET and POST requests
    Route::match(['get', 'post'], 'logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ])->name('logout');
});
