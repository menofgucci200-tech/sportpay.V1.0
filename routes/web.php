<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Language switcher (works for guests and authenticated users)
Route::get('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch')
    ->where('locale', 'fr|en');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FederationController;
use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\AthleteController;
use App\Http\Controllers\Federation\DashboardController as FederationDashboard;
use App\Http\Controllers\Club\DashboardController as ClubDashboard;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('federations', FederationController::class)->except(['create', 'show', 'edit']);
    Route::resource('clubs', ClubController::class)->except(['create', 'show', 'edit']);
    Route::get('/athletes', [AthleteController::class, 'index'])->name('athletes.index');
    Route::post('/athletes', [AthleteController::class, 'store'])->name('athletes.store');
    Route::delete('/athletes/{athlete}', [AthleteController::class, 'destroy'])->name('athletes.destroy');
});

Route::middleware(['auth', 'role:federation'])->prefix('federation')->name('federation.')->group(function () {
    Route::get('/dashboard', [FederationDashboard::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:club'])->prefix('club')->name('club.')->group(function () {
    Route::get('/dashboard', [ClubDashboard::class, 'index'])->name('dashboard');
});
