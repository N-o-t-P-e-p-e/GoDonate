<?php

use App\Http\Controllers\Volunteer\VolunteerApplicationController;
use App\Http\Controllers\Volunteer\VolunteerDashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('volunteer')->middleware('auth')->name('volunteer.')->group(function (): void {
    Route::get('/dashboard', VolunteerDashboardController::class)->name('dashboard');
    Route::get('/applications', [VolunteerApplicationController::class, 'index'])->name('applications.index');
    Route::post('/opportunities/{opportunity}/apply', [VolunteerApplicationController::class, 'store'])->name('opportunities.apply');
    Route::post('/applications/{application}/withdraw', [VolunteerApplicationController::class, 'withdraw'])->name('applications.withdraw');
    Route::get('/certificates/{certificate}', [VolunteerApplicationController::class, 'showCertificate'])->name('certificates.show');
});

