<?php

use App\Http\Controllers\Community\CommunityPresenceController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal/community')
    ->name('portal.community.')
    ->group(function () {

        Route::get('/online', [CommunityPresenceController::class, 'count'])
            ->middleware('throttle:120,1')
            ->name('online');

        Route::post('/presence', [CommunityPresenceController::class, 'heartbeat'])
            ->middleware(['auth', 'throttle:20,1'])
            ->name('presence');

    });
