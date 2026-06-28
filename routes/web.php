<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShareController;
use App\Http\Controllers\VersionController;
use Illuminate\Support\Facades\Route;

// ─────────────────────────────────────────────────────────────────────────────
// Root — redirect to dashboard
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// ─────────────────────────────────────────────────────────────────────────────
// Authenticated Routes
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // ── Dashboard ─────────────────────────────────────────────────────────────
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'search'])->name('search');

    // ── Documents ─────────────────────────────────────────────────────────────
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
        Route::patch('/{document}', [DocumentController::class, 'update'])->name('update');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');
        Route::post('/{document}/favorite', [DocumentController::class, 'toggleFavorite'])->name('favorite');
        
        // Export routes
        Route::get('/{document}/export/pdf', [DocumentController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/{document}/export/txt', [DocumentController::class, 'exportTxt'])->name('export.txt');

        // Share / Member management routes
        Route::get('/{document}/share',                           [ShareController::class, 'index'])->name('share.index');
        Route::post('/{document}/share',                          [ShareController::class, 'store'])->name('share.store');
        Route::patch('/{document}/share/{member}',                [ShareController::class, 'updateRole'])->name('share.updateRole');
        Route::delete('/{document}/share/{member}',               [ShareController::class, 'destroy'])->name('share.destroy');

        // Comment routes
        Route::get('/{document}/comments',                        [CommentController::class, 'index'])->name('comments.index');
        Route::post('/{document}/comments',                       [CommentController::class, 'store'])->name('comments.store');
        Route::patch('/{document}/comments/{comment}/resolve',    [CommentController::class, 'resolve'])->name('comments.resolve');
        Route::delete('/{document}/comments/{comment}',           [CommentController::class, 'destroy'])->name('comments.destroy');
        Route::post('/{document}/comments/{comment}/replies',     [CommentController::class, 'storeReply'])->name('comments.replies.store');

        // Version history routes
        Route::get('/{document}/versions',                        [VersionController::class, 'index'])->name('versions.index');
        Route::post('/{document}/versions',                       [VersionController::class, 'store'])->name('versions.store');
        Route::post('/{document}/versions/{version}/restore',     [VersionController::class, 'restore'])->name('versions.restore');
        Route::delete('/{document}/versions/{version}',           [VersionController::class, 'destroy'])->name('versions.destroy');
    });

    // ── Test Route for Reverb (Sprint 3.0) ──────────────────────────────────
    Route::get('/reverb-test', function () {
        \App\Events\TestReverbEvent::dispatch('Hello from Reverb! Testing WebSockets.');
        return response()->json(['status' => 'Event dispatched to document.test channel']);
    });

    // ── Profile (Breeze) ──────────────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─────────────────────────────────────────────────────────────────────────────
// Auth Routes (Laravel Breeze)
// ─────────────────────────────────────────────────────────────────────────────
require __DIR__ . '/auth.php';
