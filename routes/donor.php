<?php

use App\Http\Controllers\Donor\DonationController;
use App\Http\Controllers\Donor\DonorDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('donor')->middleware('auth')->name('donor.')->group(function (): void {
    Route::get('/dashboard', DonorDashboardController::class)->name('dashboard');
    Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
    Route::get('/donations/create', [DonationController::class, 'create'])->name('donations.create');
    Route::post('/donations', [DonationController::class, 'store'])->name('donations.store');
    Route::get('/donations/{donation}', [DonationController::class, 'show'])->name('donations.show');
    Route::post('/donations/{donation}/tracking', [DonationController::class, 'submitTracking'])->name('donations.tracking');
});

