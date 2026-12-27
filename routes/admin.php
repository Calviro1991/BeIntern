<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Web — BeIntern
|--------------------------------------------------------------------------
*/



Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
        ->name('dashboard');
});

require __DIR__ . '/users.php';

require __DIR__ . '/roles.php';
