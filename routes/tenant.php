<?php

use App\Csp\NodifiPolicy;
use App\Csp\NodifiReportOnlyPolicy;
use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\Auth;
use App\Http\Controllers\BrokerAcknowledgementController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\Salesforce\SalesforceApplicationController;
use App\Http\Controllers\Salesforce\SalesforceCanvasController;
use App\Http\Controllers\Salesforce\SalesforceToolController;
use App\Http\Middleware\SalesforceCanvasMiddleware;
use Illuminate\Support\Facades\Route;
use Spatie\Csp\AddCspHeaders;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
*/

Route::get('login/{provider}', [Auth\ProviderLoginController::class, 'redirectToProvider'])->name('sso-login');
Route::get('login/{provider}/callback', [Auth\ProviderLoginController::class, 'handleProviderCallback'])->name('sso-callback');

Route::get('privacy/{hashId}', PrivacyController::class)->name('privacy');
Route::get('broker-acknowledgement/{hashId}', BrokerAcknowledgementController::class)->name('broker-acknowledgement');

Route::middleware(
    SalesforceCanvasMiddleware::class,
    AddCspHeaders::class.':'.NodifiPolicy::class,
    AddCspHeaders::class.':'.NodifiReportOnlyPolicy::class,
)->group(function () {
    Route::post('salesforce/canvas/tool', SalesforceToolController::class)->name('salesforce.canvas.tool');
    Route::post('salesforce/canvas/application', SalesforceApplicationController::class)->name('salesforce.canvas.application');
    Route::post('salesforce/canvas', SalesforceCanvasController::class)->name('salesforce.canvas');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/api/docs/v1/', [ApiDocsController::class, 'index']);
    Route::get('/api/docs/v1/{page}', [ApiDocsController::class, 'page']);
});

Route::middleware([
    'throttle:tenant',
])->group(function () {
    Route::webhooks('webhooks/applications/psp', 'applications.psp');
    Route::webhooks('webhooks/box-sign', 'box-sign');
    Route::webhooks('webhooks/leads/unbounce', 'leads.unbounce');
    Route::webhooks('webhooks/leads/gravity-forms-broker-websites', 'leads.gravity-forms-broker-websites');
});
