<?php

use App\Http\Controllers\Admin\RoleController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;

Route::middleware([
    'auth',
    RoleMiddleware::class . ':super-admin,web',
    'can:roles.view',
])->group(function () {
    Route::resource('roles', RoleController::class);
});
