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


use App\Http\Controllers\DashboardController as AthleteDashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\FederationController;
use App\Http\Controllers\Admin\ClubController;
use App\Http\Controllers\Admin\AthleteController;
use App\Http\Controllers\Federation\DashboardController as FederationDashboard;
use App\Http\Controllers\Federation\PublicationController as FederationPublicationController;
use App\Http\Controllers\Club\DashboardController as ClubDashboard;
use App\Http\Controllers\Club\PublicationController as ClubPublicationController;

Route::get('/dashboard', [AthleteDashboard::class, 'index'])
    ->middleware(['auth', 'verified', 'role:athlete'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Payment pending page (CinetPay placeholder)
    Route::get('/payment/pending', function () {
        return view('payment.pending');
    })->name('payment.pending');
});

require __DIR__.'/auth.php';

use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('federations', FederationController::class)->except(['create', 'show', 'edit']);
    Route::resource('clubs', ClubController::class)->except(['create', 'show', 'edit']);
    Route::resource('athletes', AthleteController::class)->except(['create', 'show', 'edit']);
    Route::resource('publications', AdminPublicationController::class)->except(['create', 'show', 'edit']);
});

Route::middleware(['auth', 'role:federation'])->prefix('federation')->name('federation.')->group(function () {
    Route::get('/dashboard', [FederationDashboard::class, 'index'])->name('dashboard');

    // Publications management
    Route::resource('publications', FederationPublicationController::class)->except(['create', 'show', 'edit']);

    // Club management
    Route::resource('clubs', \App\Http\Controllers\Federation\ClubController::class)->except(['create', 'show', 'edit']);

    // Athlete management
    Route::resource('athletes', \App\Http\Controllers\Federation\AthleteController::class)->except(['create', 'show', 'edit']);
});

Route::middleware(['auth', 'role:club'])->prefix('club')->name('club.')->group(function () {
    Route::get('/dashboard', [ClubDashboard::class, 'index'])->name('dashboard');

    // Publications management
    Route::resource('publications', ClubPublicationController::class)->except(['create', 'show', 'edit']);

    // Athlete management
    Route::resource('athletes', \App\Http\Controllers\Club\AthleteController::class)->except(['create', 'show', 'edit']);
});
