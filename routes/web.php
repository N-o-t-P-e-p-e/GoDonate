<?php

use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PrivateDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\CertificateVerificationController;
use App\Http\Controllers\Public\EventExploreController;
use App\Http\Controllers\Public\FoundationExploreController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NeedBoardController;
use App\Http\Controllers\Public\StoryImpactController;
use App\Http\Controllers\Public\VolunteerExploreController;
use App\Http\Controllers\SavedItemController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', HomeController::class)->name('home');
Route::get('/events', [EventExploreController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventExploreController::class, 'show'])->name('events.show');
Route::get('/needs', [NeedBoardController::class, 'index'])->name('needs.index');
Route::get('/foundations', [FoundationExploreController::class, 'index'])->name('foundations.index');
Route::get('/foundations/{foundation:slug}', [FoundationExploreController::class, 'show'])->name('foundations.show');
Route::get('/volunteers', [VolunteerExploreController::class, 'index'])->name('volunteers.index');
Route::get('/volunteers/{opportunity}', [VolunteerExploreController::class, 'show'])->name('volunteers.show');
Route::get('/stories', [StoryImpactController::class, 'index'])->name('stories.index');
Route::get('/stories/{story:slug}', [StoryImpactController::class, 'show'])->name('stories.show');
Route::get('/certificates/{certificateNumber}', [CertificateVerificationController::class, 'show'])->name('certificates.verify');
Route::get('/about', AboutController::class)->name('about');

// Authenticated Shared Account Routes
Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/saved', [SavedItemController::class, 'index'])->name('saved.index');
    Route::post('/saved/toggle', [SavedItemController::class, 'toggle'])->name('saved.toggle');

    Route::get('/complaints', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');

    Route::get('/private/foundation-documents/{document}', [PrivateDocumentController::class, 'foundationDocument'])->name('private.foundation-document');
    Route::get('/private/inspection-photos/{image}', [PrivateDocumentController::class, 'inspectionPhoto'])->name('private.inspection-photo');
});

require __DIR__.'/auth.php';
require __DIR__.'/donor.php';
require __DIR__.'/volunteer.php';
require __DIR__.'/foundation.php';
require __DIR__.'/warehouse.php';
require __DIR__.'/admin.php';
