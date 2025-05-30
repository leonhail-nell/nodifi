<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('partner-portal');
});

Route::get('/{any?}', function () {
    return view('partner-portal');
});

Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');
