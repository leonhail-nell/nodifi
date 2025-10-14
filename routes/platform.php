<?php

use App\Http\Controllers\Auth\AccountSetupController;
use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\Documents\BrokerageAndOriginationFeeInvoice;
use App\Http\Controllers\PlatformController;
use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\Route;

/* Scramble API documentation routes */

Scramble::registerUiRoute('docs/api');
Scramble::registerJsonSpecificationRoute('docs/api.json');

/** Inline Document Previews */
Route::get('brokerage-and-origination-invoice/preview', BrokerageAndOriginationFeeInvoice\PreviewDocumentController::class)
    ->name('brokerage-and-origination-invoice.preview');

/* Platform routes */
Route::get('/', PlatformController::class);
Route::get('/{any?}', PlatformController::class)->where('any', '.*');
Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');
Route::post('/account-setup', AccountSetupController::class)
    ->middleware(['guest:'.config('fortify.guard')])
    ->name('account-setup');
