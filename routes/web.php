<?php

use App\Http\Controllers\AccessTokenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    /**
     * Access Tokens
     */
    Route::resource('/tokens', AccessTokenController::class)
        ->only(['index', 'store', 'destroy']);

    /**
     * Webhooks
     */
    Route::resource('/webhooks', WebhookController::class)
        ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);

    Route::patch('/webhooks/{webhook}/enable', [WebhookController::class, 'enable'])
        ->name('webhooks.enable');

    Route::patch('/webhooks/{webhook}/disable', [WebhookController::class, 'disable'])
        ->name('webhooks.disable');

    Route::get('/webhooks/{webhook}/reveal', [WebhookController::class, 'reveal'])
        ->name('webhooks.reveal');

    Route::post('/webhooks/{webhook}/expire', [WebhookController::class, 'expire'])
        ->name('webhooks.expire');

    /**
     * Profile
     */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
