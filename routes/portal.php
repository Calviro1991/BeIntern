<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Portal\PublicPortalController;

Route::get('/', PublicPortalController::class)->name('home');
