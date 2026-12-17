<?php

use App\Http\Controllers\Foundation\FoundationDashboardController;
use App\Http\Controllers\Foundation\FoundationEventController;
use App\Http\Controllers\Foundation\FoundationRegistrationController;
use App\Http\Controllers\Foundation\FoundationReportController;
use App\Http\Controllers\Foundation\FoundationShipmentController;
use App\Http\Controllers\Foundation\FoundationVolunteerController;
use Illuminate\Support\Facades\Route;

Route::prefix('foundation')->middleware('auth')->name('foundation.')->group(function (): void {
    Route::get('/register', [FoundationRegistrationController::class, 'create'])->name('register');
    Route::post('/register', [FoundationRegistrationController::class, 'store'])->name('register.store');

    Route::middleware('foundation')->group(function (): void {
        Route::get('/dashboard', [FoundationDashboardController::class, '__invoke'])->name('dashboard');
        Route::get('/profile', [FoundationDashboardController::class, 'profile'])->name('profile');

        Route::get('/events', [FoundationEventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [FoundationEventController::class, 'create'])
            ->middleware('foundation:true')
            ->name('events.create');
        Route::post('/events', [FoundationEventController::class, 'store'])
            ->middleware('foundation:true')
            ->name('events.store');
        Route::get('/events/{event}/edit', [FoundationEventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [FoundationEventController::class, 'update'])->name('events.update');
        Route::post('/events/{event}/submit', [FoundationEventController::class, 'submit'])->name('events.submit');

        Route::get('/shipments', [FoundationShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/shipments/{shipment}/confirm', [FoundationShipmentController::class, 'confirmDelivery'])->name('shipments.confirm');

        Route::get('/volunteers', [FoundationVolunteerController::class, 'index'])->name('volunteers.index');
        Route::post('/volunteers/{application}/review', [FoundationVolunteerController::class, 'review'])->name('volunteers.review');
        Route::post('/volunteers/{application}/attendance', [FoundationVolunteerController::class, 'attendance'])->name('volunteers.attendance');
        Route::post('/volunteers/{application}/certificate', [FoundationVolunteerController::class, 'issueCertificate'])->name('volunteers.certificate');

        Route::get('/events/{event}/report', [FoundationReportController::class, 'create'])->name('reports.create');
        Route::post('/events/{event}/report', [FoundationReportController::class, 'store'])->name('reports.store');
    });
});

