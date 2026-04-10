<?php

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

use App\Csp\AutomaticPolicy;
use App\Enums\ClientApi\Scope;
use App\Http\Controllers\AccountProvisionServiceController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\BrokerBibleController;
use App\Http\Controllers\Api\ConnectorsController;
use App\Http\Controllers\Api\ConnectorTypesController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\Integrations\CreateCreditGuideAndQuoteController;
use App\Http\Controllers\Api\Integrations\CreateLixiApplicationController;
use App\Http\Controllers\Api\Integrations\CreatePrivacyDisclosureController;
use App\Http\Controllers\Api\KycSearchController;
use App\Http\Controllers\Api\MyCrmApplicationController;
use App\Http\Controllers\Api\Proxies\Nodifi\AbnController;
use App\Http\Controllers\Api\Proxies\Nodifi\GlassesGuideController;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Controllers\Api\ServiceabilityCalculatorController;
use App\Http\Controllers\Api\TransferApplicationController;
use App\Http\Controllers\Api\Widget\InitializeController;
use App\Http\Controllers\Api\Widget\RunQuoteController;
use App\Http\Controllers\Api\Widget\ServeScriptController;
use App\Http\Controllers\Api\Widget\SubmitController;
use App\Http\Controllers\Api\WisrPartnerController;
use App\Http\Controllers\Auth\ConfirmTwoFactorAuthenticationController;
use App\Http\Controllers\BidPdfSignController;
use App\Http\Controllers\BoxController;
use App\Http\Controllers\CreditProposalDisclosureController;
use App\Http\Controllers\GenerateCreditProposalDisclosure;
use App\Http\Controllers\KycApplicationController;
use App\Http\Controllers\KycLookupController;
use App\Http\Controllers\LixiTransactionServiceController;
use App\Http\Controllers\NodifiCxController;
use App\Http\Controllers\PrivacyDisclosureController;
use App\Http\Controllers\SimpleKycPdfReport;
use App\Http\Controllers\SimpleKycTreeReport;
use App\Http\Controllers\SupportingDocumentsController;
use App\Http\Controllers\ValidCreditLicenseController;
use App\Http\Middleware\DefaultHeaders;
use App\Http\Middleware\ResolvePlatformContext;
use App\IntroducerApi\Http\Controllers\CreateIntroducerReferralController;
use App\IntroducerApi\Http\Controllers\GetIntroducerReferralController;
use App\Models\Application\Application;
use App\ReferralHubs\Http\Controllers\CreateReferralController;
use App\ReferralHubs\Http\Controllers\CreateReferralNoteController;
use App\ReferralHubs\Http\Controllers\GetAvailableHubsController;
use App\ReferralHubs\Http\Controllers\GetReferralController;
use App\ReferralHubs\Http\Controllers\GetReferralNoteController;
use App\ReferralHubs\Http\Controllers\GetReferralNotesController;
use App\Webhooks\Http\Controllers\DeleteWebhookController;
use App\Webhooks\Http\Controllers\RegisterWebhookController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\RecoveryCodeController;
use Laravel\Fortify\Http\Controllers\TwoFactorAuthenticationController;
use Laravel\Fortify\Http\Controllers\TwoFactorQrCodeController;
use Laravel\Passport\Http\Middleware\CheckToken;
use Spatie\Csp\AddCspHeaders;

Route::domain(config('app.external_api_domain'))->middleware([
    'client',
    'throttle:tenant',
    DefaultHeaders::class,
])->name('external-api:')->prefix('api')->group(__DIR__.'/external-api.php');

Route::prefix('api')->group(function () {
    Route::middleware([
        'throttle',
    ])->prefix('widget')->name('widget.')->group(function () {
        Route::get('/nodificx', NodifiCxController::class)->middleware([AddCspHeaders::class.':'.AutomaticPolicy::class]);
        Route::get('/nodificx.js', [ServeScriptController::class, 'iframe']);
        Route::get('/nodificx-widget.js', [ServeScriptController::class, 'widget'])->name('nodificx');

        Route::post('/initialize', InitializeController::class)->name('initialize');
        Route::post('/run-quote', RunQuoteController::class)->name('run-quote');
        Route::post('/submit', SubmitController::class)->name('submit');
    });

    Route::middleware([
        'client',
        ResolvePlatformContext::class,
        'throttle:tenant',
        DefaultHeaders::class,
    ])->group(function () {
        Route::prefix('webhooks')->name('webhooks.')->group(function () {
            Route::post('/', RegisterWebhookController::class)->name('create');
            Route::delete('/{id}', DeleteWebhookController::class)->name('delete');
        });
    });

    // Client credentials routes.
    Route::middleware([
        'client',
        ResolvePlatformContext::class,
        'throttle:tenant',
        DefaultHeaders::class,
    ])->prefix('client')->name('client.')->group(function () {
        Route::prefix('referrals')->name('referrals.')
            ->middleware([
                'client:'.Scope::SubmitReferral->value,
            ])
            ->group(function () {
                Route::post('/', CreateReferralController::class)
                    ->name('create');

                Route::get('/hubs', GetAvailableHubsController::class)
                    ->name('hubs');

                Route::bind('referral', function ($referral): Application {
                    return Application::where('guid', $referral)->firstOrFail();
                });

                Route::prefix('{referral:guid}')->group(function () {
                    Route::get('/', GetReferralController::class)->name('get');
                    Route::get('notes', GetReferralNotesController::class)->name('notes');
                    Route::post('notes', CreateReferralNoteController::class)->name('notes.create');
                    Route::get('notes/{brokerNote:id}', GetReferralNoteController::class)->name('notes.show');
                });
            });

        Route::name('integrations.')
            ->withoutMiddleware(['api', CheckToken::class])
            ->group(function () {
                Route::middleware('client:'.Scope::LoanOptionsIntegration->value)->group(function () {
                    Route::prefix('lixi')->name('lixi.')->group(function () {
                        Route::post('/applications', CreateLixiApplicationController::class)->name('applications.create');
                    });
                });

                Route::prefix('documents')->name('documents.')->group(function () {
                    Route::post('/privacy-disclosure', CreatePrivacyDisclosureController::class)
                        ->middleware('client:'.Scope::CreatePrivacyDisclosure->value)
                        ->name('privacy-disclosure.create');

                    Route::post('/credit-guide', CreateCreditGuideAndQuoteController::class)
                        ->middleware('client:'.Scope::CreateCreditGuideAndQuote->value)
                        ->name('credit-guide.create');
                });
            });
    });

    // Introducer Portal API routes.
    Route::middleware([
        'client',
        ResolvePlatformContext::class,
        'throttle:tenant',
        DefaultHeaders::class,
    ])->group(function () {
        Route::prefix('referrals')->name('introducer.referrals.')
            ->middleware([
                'client:'.Scope::SubmitReferral->value,
            ])
            ->group(function () {
                Route::post('/', CreateIntroducerReferralController::class)
                    ->name('create');

                Route::prefix('{referral:guid}')->group(function () {
                    Route::get('/', GetIntroducerReferralController::class)->name('show');
                });
            });
    });

    Route::middleware([
        ResolvePlatformContext::class,
        'throttle:tenant',
    ])->group(function () {
        Route::middleware([
            'request.identify',
        ])->prefix('v2')->name('api.v2.')->group(base_path('routes/api-v2.php'));

        // Signed routes
        Route::get('/kyc/{lookup}/reports/pdf', SimpleKycPdfReport::class)
            ->name('kyc.reports.pdf.show');

        Route::get('/kyc/{lookup}/reports/tree', SimpleKycTreeReport::class)
            ->name('kyc.reports.tree.show');

        Route::prefix('v1')->group(function () {
            // Auth : Forgot Password — intentionally unauthenticated (token not required)
            Route::prefix('password')->group(function () {
                Route::post('forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
                Route::post('reset', [ResetPasswordController::class, 'resetPassword']);
            });

            // Bid Docu Sign
            Route::post('bid/{application:guid}/sign', BidPdfSignController::class)->name('bid-sign');

            // Proxies
            Route::middleware(['auth:mycrm,api,sanctum', 'request.identify'])->group(function () {
                Route::get('box-token', [BoxController::class, 'token'])->name('box-token');

                Route::post('two-factor-enable', [TwoFactorAuthenticationController::class, 'store'])->name('api.v1.2fa.enable');
                Route::post('two-factor-confirm', ConfirmTwoFactorAuthenticationController::class)->name('api.v1.2fa.confirm');
                Route::get('two-factor-qr-code', [TwoFactorQrCodeController::class, 'show'])->name('api.v1.2fa.qr-code');
                Route::get('two-factor-recovery-codes', [RecoveryCodeController::class, 'index'])->name('api.v1.2fa.recovery-codes');

                Route::prefix('run')->group(function () {
                    // These endpoints are proxied through to the Lightning platform API
                    Route::post('quote', [QuoteController::class, 'run'])->name('run-quote');
                    Route::post('glasses-guide', [GlassesGuideController::class, 'run'])->name('run-glasses-guide');
                    Route::post('abn-lookup', [AbnController::class, 'run'])->name('run-abn-lookup');

                    Route::middleware('feature:broker_bible')->prefix('broker-bible')->group(function () {
                        Route::get('/{appendix?}/{for?}', BrokerBibleController::class)->name('run-broker-bible');
                    });

                    Route::resource('connector-types', ConnectorTypesController::class)->only('index');
                    Route::resource('connectors', ConnectorsController::class)->only(['index', 'store', 'update', 'destroy']);

                    Route::post('serviceability', ServiceabilityCalculatorController::class)
                        ->name('run-serviceability-calculator')
                        ->middleware('feature:serviceability_calculator');

                    Route::get('transfer-application/applicable-users', [TransferApplicationController::class, 'applicableUsers'])
                        ->name('transfer-application-applicable-users');
                    Route::get('transfer-application/applicable-groups', [TransferApplicationController::class, 'applicableGroups'])
                        ->name('transfer-application-applicable-groups');
                    Route::post('transfer-application', [TransferApplicationController::class, 'transfer'])
                        ->name('transfer-application');

                    Route::post('/lixi-transaction', LixiTransactionServiceController::class)->name('run-lixi-transaction');
                    Route::post('/salesforce-account-provision', AccountProvisionServiceController::class)->name('run-salesforce-account-provision');
                });

                Route::prefix('mycrm')->group(function () {
                    Route::get('application', [MyCrmApplicationController::class, 'index'])->name('mycrm.application.schema');
                    Route::get('application/{application}', [MyCrmApplicationController::class, 'show'])->name('mycrm.application');
                    Route::put('application/{application}', [MyCrmApplicationController::class, 'update'])->name('mycrm.application.update');
                });

                Route::get('dashboard', DashboardController::class)->name('dashboard');

                Route::get('/wisr-partners', WisrPartnerController::class)->name('wisr.partners');

                // Simple KYC Tool.
                Route::prefix('kyc')->name('kyc.')->group(function () {
                    Route::post('/search', KycSearchController::class)->name('search');

                    Route::get('/', [KycLookupController::class, 'index'])->name('lookups.index');
                    Route::post('/', [KycLookupController::class, 'store'])->name('lookups.store');
                    Route::post('/{lookup}/applications', KycApplicationController::class)->name('lookups.applications.store');
                    Route::get('/{lookup}', [KycLookupController::class, 'show'])->name('lookups.show');
                });

                Route::prefix('applications')->name('applications.')->group(function () {
                    Route::get('{application:guid}/supporting-documents', SupportingDocumentsController::class)->name('supporting-documents');
                    Route::post('{application:guid}/people/{person}/privacy-disclosures', [PrivacyDisclosureController::class, 'store'])->name('people.privacy-disclosures.store');
                    Route::get('{application:guid}/people/{person}/privacy-disclosure', [PrivacyDisclosureController::class, 'show'])->name('people.privacy-disclosures.show');
                    Route::get('{application:guid}/people/{person}/privacy-disclosures', [PrivacyDisclosureController::class, 'index'])->name('people.privacy-disclosures.index');
                    Route::post('{application:guid}/credit-proposal-disclosures', [CreditProposalDisclosureController::class, 'store'])->name('credit-proposal-disclosures.store');
                    Route::patch('{application:guid}/credit-proposal-disclosures', [CreditProposalDisclosureController::class, 'update'])->name('credit-proposal-disclosures.update');
                    Route::post('{application:guid}/generate-credit-proposal-disclosures', GenerateCreditProposalDisclosure::class)->name('credit-proposal-disclosures.generate');
                    Route::get('{application:guid}/credit-proposal-disclosures', [CreditProposalDisclosureController::class, 'index'])->name('credit-proposal-disclosures.index');
                    Route::get('{application:guid}/credit-proposal-disclosure', [CreditProposalDisclosureController::class, 'show'])->name('credit-proposal-disclosures.show');
                    Route::get('{application:guid}/valid-credit-license', ValidCreditLicenseController::class)->name('valid-credit-license');
                });
            });
        });
    });
});
