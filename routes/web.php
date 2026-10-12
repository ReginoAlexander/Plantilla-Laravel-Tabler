<?php

use App\Http\Controllers\SignInController;
use App\Http\Controllers\SignUpController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function() {
    Route::get('/signUp', [SignUpController::class, 'index'])->name('signUp.index');
    Route::post('/signUp', [SignUpController::class, 'store'])->name('signUp.store');

    Route::get('/login', [SignInController::class, 'index'])->name('login');
    Route::post('/login', [SignInController::class, 'store'])->name('signIn.store');

});



Route::middleware('auth')->group(function() {
    Route::post('/logout', [SignInController:: class, 'logout'])->name('logout');

    Route::get('/dashboard', function(){
        return view('dashboard.dashboard');
    })->middleware('auth')->name('dashboard');

});
