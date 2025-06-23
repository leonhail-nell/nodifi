<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\PlatformController;
use Illuminate\Support\Facades\Route;

Route::get('/', PlatformController::class);
Route::get('/{any?}', PlatformController::class)->where('any', '.*');
Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class);
