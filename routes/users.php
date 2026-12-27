<?php

use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'can:users.view'])->group(function () {

    Route::resource('users', UserController::class);

    Route::patch('users/{user}/deactivate', [
        UserController::class,
        'deactivate',
    ])->name('users.deactivate');

    Route::get('users/{user}/roles', [
        UserController::class,
        'editRoles',
    ])->name('users.roles.edit');

    Route::put('users/{user}/roles', [
        UserController::class,
        'updateRoles',
    ])->name('users.roles.update');

});
