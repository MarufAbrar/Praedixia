<?php

use App\Livewire\Auth\DashboardRedirect;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Logout;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');
// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirect::class)->name('dashboard');

    // CHW routes
    Route::middleware('role:chw')->prefix('chw')->name('chw.')->group(function () {
        Route::get('/dashboard', function () {
            return view('chw.dashboard');
        })->name('dashboard');
    });

    // Official routes
    Route::middleware('role:official')->prefix('official')->name('official.')->group(function () {
        Route::get('/dashboard', function () {
            return view('official.dashboard');
        })->name('dashboard');
    });
});

// Logout route - Make sure this exists
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
