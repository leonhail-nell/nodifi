<?php

use App\Csp\NodifiPolicy;
use App\Http\Controllers\Auth\AccountSetupController;
use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\Documents\BrokerageAndOriginationFeeInvoice;
use App\Http\Controllers\PlatformController;
use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\Route;
use Spatie\Csp\AddCspHeaders;

/* Scramble API documentation routes — excluded from CSP as they load external
   scripts from unpkg.com and use inline scripts that vary per platform. */

Route::withoutMiddleware(AddCspHeaders::class.':'.NodifiPolicy::class)->group(function () {
    Scramble::registerUiRoute('docs/api');
    Scramble::registerJsonSpecificationRoute('docs/api.json');
});

/** Inline Document Previews */
Route::get('brokerage-and-origination-invoice/preview', BrokerageAndOriginationFeeInvoice\PreviewDocumentController::class);

/* Platform routes */
Route::get('/', PlatformController::class);
Route::get('/{any?}', PlatformController::class)->where('any', '(?!api\/|admin|nova-api\/|nova-vendor\/|horizon|oauth\/|odata$|odata\/|login\/okta|privacy\/|broker-acknowledgement\/).*');
Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class);
Route::post('/account-setup', AccountSetupController::class)
    ->middleware(['guest:'.config('fortify.guard')]);
