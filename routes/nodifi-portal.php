<?php

use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('nodifi');
});

Route::get('/{any?}', function () {
    return view('nodifi');
})->where('any', '.*');

Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');
