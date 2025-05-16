<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\Auth\SetupTwoFactorAuthenticationController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Fortify;

Route::get('two-factor-qr-code', SetupTwoFactorAuthenticationController::class)->name('2fa.qr-code');
Route::post('two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');

Route::get('/{any?}', function () {
    return view('afx');
})->where('any', '.*');

Route::get('/', function () {
    return view('afx');
});
