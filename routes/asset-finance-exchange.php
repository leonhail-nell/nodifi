<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('afx');
});

Route::get('/{any?}', function () {
    return view('afx');
})->where('any', '.*');

Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');
