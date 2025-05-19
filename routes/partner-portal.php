<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\Auth\SetupTwoFactorAuthenticationController;
use Illuminate\Support\Facades\Route;

Route::get('/two-factor-setup', SetupTwoFactorAuthenticationController::class)->name('two-factor.setup');
Route::post('two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');

Route::get('/{any?}', function () {
    return view('partner-portal');
})->where('any', '.*');

Route::get('/', function () {
    return view('partner-portal');
});
