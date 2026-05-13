<?php

use App\Http\Controllers\Official\DashboardController;
use App\Http\Controllers\ReportController;
use App\Livewire\Auth\DashboardRedirect;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Logout;
use App\Livewire\Auth\Register;
use App\Livewire\CHW\ReportForm;
use App\Livewire\CHW\ReportForm as CHWReportForm;
use App\Livewire\CHW\ReportsList;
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

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardRedirect::class)->name('dashboard');

    // CHW routes
    Route::middleware('role:chw')->prefix('chw')->name('chw.')->group(function () {
        Route::get('/dashboard', function () {
            return view('chw.dashboard');
        })->name('dashboard');

        // Report routes
        // Route::get('/reports/create', ReportForm::class)->name('chw.reports.create');
        // Route::get('/reports', ReportsList::class)->name('chw.reports.index');
    });


    // Official routes
    Route::middleware('role:official')->prefix('official')->name('official.')->group(function () {
        Route::get('/dashboard', function () {
            return view('official.dashboard');
        })->name('dashboard');
    });
});
Route::middleware('role:chw')->group(function () {
    Route::get('/chw/reports', [ReportController::class, 'index'])->name('chw.reports.index');
    Route::get('/chw/reports/create', [ReportController::class, 'create'])->name('chw.reports.create');
    Route::post('/chw/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/chw/reports/{id}', [ReportController::class, 'show'])->name('chw.reports.show');
});
// Official routes
Route::middleware('role:official')->prefix('official')->name('official.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/alerts', [DashboardController::class, 'alerts'])->name('alerts');
    Route::get('/alerts/{id}', [DashboardController::class, 'showAlert'])->name('alerts.show');
    Route::post('/alerts/{id}/verify', [DashboardController::class, 'verifyAlert'])->name('alerts.verify');
    Route::post('/alerts/{id}/dismiss', [DashboardController::class, 'dismissAlert'])->name('alerts.dismiss');
});
// Logout route - Make sure this exists
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
