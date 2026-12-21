<?php

use App\Http\Controllers\BarangayController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BarangayController::class, 'welcome'])->name('welcome');
Route::get('/home', [BarangayController::class, 'home'])->name('home');
Route::get('/community/updates', [BarangayController::class, 'communityUpdates'])->name('community.updates');

Route::get('/register', [BarangayController::class, 'registerForm'])->name('register');
Route::post('/register', [BarangayController::class, 'register'])->middleware('throttle:5,1');
Route::get('/login', [BarangayController::class, 'loginForm'])->name('login');
Route::post('/login', [BarangayController::class, 'login'])->middleware('throttle:6,1');

Route::get('/announcements', [BarangayController::class, 'announcements'])->name('announcements');
Route::get('/announcements/new', [BarangayController::class, 'announcementForm'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.new');
Route::post('/announcements', [BarangayController::class, 'createAnnouncement'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.create');
Route::get('/announcements/{announcement}/edit', [BarangayController::class, 'editAnnouncement'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.edit');
Route::put('/announcements/{announcement}', [BarangayController::class, 'updateAnnouncement'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.update');
Route::patch('/announcements/{announcement}/pin', [BarangayController::class, 'toggleAnnouncementPin'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.pin');
Route::get('/announcements/{announcement}', [BarangayController::class, 'showAnnouncement'])
    ->name('announcements.show');
Route::delete('/announcements/{announcement}', [BarangayController::class, 'deleteAnnouncement'])
    ->middleware(['auth', 'role:official'])
    ->name('announcements.delete');

Route::get('/availability', [BarangayController::class, 'availability'])->name('availability');
Route::get('/feedback', [BarangayController::class, 'feedback'])->name('feedback');
Route::get('/archives/{type}', [BarangayController::class, 'archived'])->middleware(['auth','role:official'])->name('archives');
Route::post('/archives/{type}/{id}/restore', [BarangayController::class, 'restoreRecord'])->middleware(['auth','role:official'])->name('archives.restore');
Route::post('/feedback', [BarangayController::class, 'createFeedback'])->middleware(['auth','role:resident','throttle:5,1'])->name('feedback.create');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [BarangayController::class, 'logout'])->name('logout');
    Route::get('/account', [BarangayController::class, 'account'])->name('account');
    Route::post('/account/password', [BarangayController::class, 'changePassword'])->name('password.change');

    Route::middleware('role:resident')->group(function () {
        Route::get('/requests', [BarangayController::class, 'requests'])->name('requests');
        Route::get('/requests/archive', [BarangayController::class, 'requestArchive'])->name('requests.archive');
        Route::post('/requests/{residentRequest}/archive', [BarangayController::class, 'archiveOwnRequest'])->name('requests.archive-item');
        Route::post('/requests/{residentRequest}/restore', [BarangayController::class, 'restoreOwnRequest'])->name('requests.restore');
        Route::post('/requests/{residentRequest}/confirm-received', [BarangayController::class, 'confirmRequestReceived'])->name('requests.confirm-received');
        Route::get('/requests/new', [BarangayController::class, 'requestForm'])->name('requests.new');
        Route::post('/requests', [BarangayController::class, 'createRequest'])->middleware('throttle:5,1')->name('requests.create');
    });

    Route::get('/requests/{residentRequest}/attachment', [BarangayController::class, 'downloadRequestAttachment'])->name('requests.attachment');

    Route::middleware('role:official')->group(function () {
        Route::get('/reset', [BarangayController::class, 'resetForm'])->name('reset');
        Route::post('/reset', [BarangayController::class, 'resetSystem'])->name('reset.run');
        Route::post('/archive/{type}/{id}', [BarangayController::class, 'archiveRecord'])->name('archive');
        Route::get('/queue', [BarangayController::class, 'queue'])->name('queue');
        Route::patch('/requests/{residentRequest}', [BarangayController::class, 'updateRequest'])->name('requests.update');
        Route::patch('/feedback/{feedback}/reply', [BarangayController::class, 'replyFeedback'])->name('feedback.reply');
        Route::post('/availability', [BarangayController::class, 'setAvailability'])->name('availability.set');
        Route::delete('/availability/{availability}', [BarangayController::class, 'deleteAvailability'])->name('availability.delete');
        Route::get('/officials', [BarangayController::class, 'officials'])->name('officials');
        Route::post('/officials', [BarangayController::class, 'addOfficial'])->name('officials.create');
        Route::get('/resident-request-notifications', [BarangayController::class, 'residentRequestNotifications'])->name('resident-request-notifications');
        Route::post('/resident-request-notifications/review', [BarangayController::class, 'markResidentRequestNotificationsReviewed'])->name('resident-request-notifications.review');
        Route::get('/resident-approvals', [BarangayController::class, 'residentApprovals'])->name('residents.approvals');
        Route::post('/resident-approvals/{user}/approve', [BarangayController::class, 'approveResident'])->name('residents.approve');
        Route::delete('/resident-approvals/{user}/deny', [BarangayController::class, 'denyResident'])->name('residents.deny');
    });
});
