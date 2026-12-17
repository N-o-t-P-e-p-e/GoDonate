<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminGovernanceController;
use App\Http\Controllers\Admin\AdminImpactReportController;
use App\Http\Controllers\Admin\AdminShipmentController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminWarehouseController;
use App\Http\Controllers\Admin\AllocationController;
use App\Http\Controllers\Admin\VerificationCenterController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->middleware(['auth', 'role:platform_admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::get('/verifications', [VerificationCenterController::class, 'index'])->name('verifications.index');
        Route::post('/verifications/foundations/{foundation}', [VerificationCenterController::class, 'verifyFoundation'])->name('verifications.foundation');
        Route::post('/verifications/events/{event}', [VerificationCenterController::class, 'verifyEvent'])->name('verifications.event');
        Route::post('/verifications/donations/{donation}', [VerificationCenterController::class, 'verifyDonation'])->name('verifications.donation');

        Route::get('/allocations', [AllocationController::class, 'index'])->name('allocations.index');
        Route::post('/allocations', [AllocationController::class, 'store'])->name('allocations.store');

        Route::get('/shipments', [AdminShipmentController::class, 'index'])->name('shipments.index');
        Route::post('/shipments/{allocation}', [AdminShipmentController::class, 'store'])->name('shipments.store');

        Route::get('/reports', [AdminImpactReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{report}/review', [AdminImpactReportController::class, 'review'])->name('reports.review');

        Route::get('/governance', [AdminGovernanceController::class, 'index'])->name('governance.index');
        Route::post('/governance/complaints/{complaint}/resolve', [AdminGovernanceController::class, 'resolveComplaint'])->name('governance.complaints.resolve');
        Route::post('/governance/stories', [AdminGovernanceController::class, 'storeStory'])->name('governance.stories.store');

        Route::get('/warehouses', [AdminWarehouseController::class, 'index'])->name('warehouses.index');
        Route::post('/warehouses', [AdminWarehouseController::class, 'store'])->name('warehouses.store');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/roles', [AdminUserController::class, 'updateRoles'])->name('users.roles');
    });

