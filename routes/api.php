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

use App\Actions\ServicingCalculator\CalculateServiceability;
use App\Csp\AutomaticPolicy;
use App\Http\Controllers\Api\AbrSearchController;
use App\Http\Controllers\Api\AccessibleUsersController;
use App\Http\Controllers\Api\Application\GetApplicationController;
use App\Http\Controllers\Api\Application\SecuritiesController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\BrokerBibleController;
use App\Http\Controllers\Api\Calculators\CalculateBasController;
use App\Http\Controllers\Api\Calculators\DownloadBasController;
use App\Http\Controllers\Api\ConnectorsController;
use App\Http\Controllers\Api\ConnectorTypesController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\Document\BrokerageAndOriginationInvoice;
use App\Http\Controllers\Api\Document\GetLendersController;
use App\Http\Controllers\Api\Document\ListDocumentsController;
use App\Http\Controllers\Api\Document\TaxInvoiceRequest;
use App\Http\Controllers\Api\FillApplicationRolesController;
use App\Http\Controllers\Api\GlassGuide\GlassGuideController;
use App\Http\Controllers\Api\Groups\TeamMembersController;
use App\Http\Controllers\Api\KycSearchController;
use App\Http\Controllers\Api\MyCrmApplicationController;
use App\Http\Controllers\Api\NodifiServicesController;
use App\Http\Controllers\Api\Proxies\Nodifi\AbnController;
use App\Http\Controllers\Api\Proxies\Nodifi\GlassesGuideController;
use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Controllers\Api\Quotes\QuotesController;
use App\Http\Controllers\Api\ServiceabilityCalculatorController;
use App\Http\Controllers\Api\TransferApplicationController;
use App\Http\Controllers\Api\User\CurrentUser;
use App\Http\Controllers\Api\Widget\InitializeController;
use App\Http\Controllers\Api\Widget\RunQuoteController;
use App\Http\Controllers\Api\Widget\ServeScriptController;
use App\Http\Controllers\Api\Widget\SubmitController;
use App\Http\Controllers\Api\WisrPartnerController;
use App\Http\Controllers\ApiDocsController;
use App\Http\Controllers\ApplicationsController;
use App\Http\Controllers\BidPdfSignController;
use App\Http\Controllers\BoxController;
use App\Http\Controllers\CreditProposalDisclosureController;
use App\Http\Controllers\FlowStatusController;
use App\Http\Controllers\GenerateCreditProposalDisclosure;
use App\Http\Controllers\JsonApiController;
use App\Http\Controllers\KycApplicationController;
use App\Http\Controllers\KycLookupController;
use App\Http\Controllers\LeadsController;
use App\Http\Controllers\LenderResourceFilesController;
use App\Http\Controllers\NodifiCxController;
use App\Http\Controllers\PrivacyDisclosureController;
use App\Http\Controllers\QuoteSettingsController;
use App\Http\Controllers\SimpleKycPdfReport;
use App\Http\Controllers\SimpleKycTreeReport;
use App\Http\Controllers\SupportingDocumentsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ValidCreditLicenseController;
use App\Http\Controllers\YTDWageCalculatorController;
use App\Http\Middleware\InitializeTenancyByWidgetSecret;
use App\Http\Middleware\PreventAccessFromTenantDomains;
use CloudCreativity\LaravelJsonApi\Facades\JsonApi;
use Illuminate\Support\Facades\Route;
use Spatie\Csp\AddCspHeaders;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::webhooks('webhooks/box-sign', 'box-sign');

Route::middleware([
    PreventAccessFromTenantDomains::class,
    'throttle',
])->prefix('widget')->name('widget.')->group(function () {
    Route::get('/nodificx', NodifiCxController::class)->middleware([AddCspHeaders::class.':'.AutomaticPolicy::class]);
    Route::get('/nodificx.js', [ServeScriptController::class, 'iframe']);
    Route::get('/nodificx-widget.js', [ServeScriptController::class, 'widget'])->name('nodificx');

    Route::middleware(InitializeTenancyByWidgetSecret::class)->group(function () {
        Route::post('/initialize', InitializeController::class)->name('initialize');
        Route::post('/run-quote', RunQuoteController::class)->name('run-quote');
        Route::post('/submit', SubmitController::class)->name('submit');
    });
});

Route::middleware([
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    'throttle:tenant',
])->group(function () {
    Route::middleware(['internal.only'])->group(function () {
        Route::get('/api/docs/v1/', [ApiDocsController::class, 'index']);
        Route::get('/api/docs/v1/{page}', [ApiDocsController::class, 'page']);
    });

    // Signed routes
    Route::get('/kyc/{lookup}/reports/pdf', SimpleKycPdfReport::class)
        ->name('kyc.reports.pdf.show');

    Route::get('/kyc/{lookup}/reports/tree', SimpleKycTreeReport::class)
        ->name('kyc.reports.tree.show');

    Route::prefix('api/v1')->group(function () {
        // Auth : Forgot Password
        Route::prefix('password')->middleware(['auth.token', 'auth:api'])->group(function () {
            Route::post('forgot-password', [ForgotPasswordController::class, 'forgotPassword']);
            Route::post('reset', [ResetPasswordController::class, 'resetPassword']);
        });

        //Bid Docu Sign
        Route::post('bid/{application:guid}/sign', BidPdfSignController::class)->name('bid-sign');

        // Proxies
        Route::middleware(['auth.token', 'auth:api,mycrm', 'nodifi.services', 'request.identify'])->group(function () {
            Route::get('box-token', [BoxController::class, 'token'])->name('box-token');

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

                Route::post('fill-application-roles', FillApplicationRolesController::class)
                    ->name('fill-application-roles')
                    ->middleware('feature:fill_application');

                Route::get('transfer-application/applicable-users', [TransferApplicationController::class, 'applicableUsers'])
                    ->name('transfer-application-applicable-users');
                Route::get('transfer-application/applicable-groups', [TransferApplicationController::class, 'applicableGroups'])
                    ->name('transfer-application-applicable-groups');
                Route::post('transfer-application', [TransferApplicationController::class, 'transfer'])
                    ->name('transfer-application');

                Route::post('{serviceName}', [NodifiServicesController::class, 'run'])->name('run-service');
            });

            Route::prefix('mycrm')->group(function () {
                Route::get('application', [MyCrmApplicationController::class, 'index'])->name('mycrm.application.schema');
                Route::get('application/{application}', [MyCrmApplicationController::class, 'show'])->name('mycrm.application');
                Route::put('application/{application}', [MyCrmApplicationController::class, 'update'])->name('mycrm.application.update');
            });

            Route::get('dashboard', DashboardController::class)->name('dashboard');

            Route::get('/wisr-partners', WisrPartnerController::class)->name('wisr.partners');

            Route::get('/abr/search/{type?}', AbrSearchController::class)->name('abr.search');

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

    Route::middleware([
        'auth.token',
        'auth:api,mycrm',
        'request.identify',
    ])->prefix('api/v2')->name('api.v2.')->group(function () {
        Route::prefix('applications')->name('applications.')->group(function () {
            Route::get('{application:guid}', GetApplicationController::class)->name('application');
        });

        Route::prefix('blocks')->name('blocks.')->group(function () {
            Route::get('{application:guid}', [ApplicationsController::class, 'blocks'])->name('blocks');
        });

        Route::prefix('securities')->name('securities.')->group(function () {
            Route::get('{application:guid}', SecuritiesController::class)->name('securities');
            Route::get('{application:guid}/{security}', [SecuritiesController::class, 'edit'])->name('edit');
        });

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('current-user', CurrentUser::class)->name('current-user');
            Route::get('accessible-users', AccessibleUsersController::class)->name('accessible-users');
        });

        Route::prefix('groups')->name('groups.')->group(function () {
            Route::get('{group:id}/team-members', TeamMembersController::class)->name('team-members');
        });

        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', ListDocumentsController::class)->name('index');
            Route::get('lenders', GetLendersController::class)->name('lenders');

            Route::get('tax-invoice-request/customer', TaxInvoiceRequest\GetCustomerController::class)
                ->name('tax-invoice-request.customer');

            Route::get('brokerage-and-origination-invoice/suggested-target', BrokerageAndOriginationInvoice\SuggestedTargetController::class)
                ->name('brokerage-and-origination-invoice.suggested-target');
        });

        Route::prefix('quotes')->name('quotes.')->group(function () {
            Route::get('/', [QuotesController::class, 'index'])->name('index');
            Route::post('/', [QuotesController::class, 'store'])->name('store');
            Route::post('/run', [QuotesController::class, 'run'])->name('run');
            Route::get('/{quoteSetting}', [QuotesController::class, 'show'])->name('show');
            Route::patch('/{quoteSetting}', [QuotesController::class, 'edit'])->name('edit');
            Route::delete('/{quoteSetting}', [QuotesController::class, 'destroy'])->name('delete');
            Route::post('/{quoteSetting}/generate-pdf', [QuotesController::class, 'generatePDF'])->name('pdf');
        });

        Route::prefix('glass-guide')->name('glass-guide.')->group(function () {
            Route::get('/years', [GlassGuideController::class, 'years'])->name('years');
            Route::get('/manufacturers', [GlassGuideController::class, 'manufacturers'])->name('manufacturers');
            Route::get('/models', [GlassGuideController::class, 'models'])->name('models');
            Route::get('/variants', [GlassGuideController::class, 'variants'])->name('variants');
            Route::get('/auto-details', [GlassGuideController::class, 'autoDetails'])->name('auto-details');
            Route::get('/vehicle-specification', [GlassGuideController::class, 'vehicleSpecification'])->name('vehicle-specification');
            Route::get('/kilometer-adjustment', [GlassGuideController::class, 'kilometerAdjustment'])->name('kilometer-adjustment');
        });

        Route::prefix('lender-resources')->name('lender-resources.')->group(function () {
            Route::get('box-token', LenderResourceFilesController::class)->name('box-token');

            Route::middleware('feature:broker_bible')->prefix('broker-bible')->group(function () {
                Route::get('/{appendix?}/{for?}', BrokerBibleController::class)->name('run-broker-bible');
            });
        });

        Route::prefix('documents')->name('documents.')->group(function () {
            Route::get('/', ListDocumentsController::class)->name('index');
            Route::get('lenders', GetLendersController::class)->name('lenders');

            Route::get('tax-invoice-request/customer', TaxInvoiceRequest\GetCustomerController::class)
                ->name('tax-invoice-request.customer');

            Route::get('brokerage-and-origination-invoice/suggested-target', BrokerageAndOriginationInvoice\SuggestedTargetController::class)
                ->name('brokerage-and-origination-invoice.suggested-target');
        });

        Route::get('/abr/search/{type?}', AbrSearchController::class)->name('abr.search');
        Route::post('servicing-calculator', CalculateServiceability::class)->name('servicing-calculator.calculate');

        Route::prefix('calculators')->name('calculators.')->group(function () {
            Route::post('ytd-wage', YTDWageCalculatorController::class)
                ->name('ytd-wage');
            Route::post('business-activity-statement', CalculateBasController::class)
                ->name('business-activity-statement');
            Route::post('business-activity-statement/download', DownloadBasController::class)
                ->name('business-activity-statement.download');
        });

        Route::prefix('kyc')->name('kyc.')->group(function () {
            Route::post('/search', KycSearchController::class)->name('search');

            Route::get('/', [KycLookupController::class, 'index'])->name('lookups.index');
            Route::post('/', [KycLookupController::class, 'store'])->name('lookups.store');
            Route::post('/{lookup}/applications', KycApplicationController::class)->name('lookups.applications.store');
            Route::get('/{lookup}', [KycLookupController::class, 'show'])->name('lookups.show');
        });

        Route::resource('connector-types', ConnectorTypesController::class)->only('index');
        Route::resource('connectors', ConnectorsController::class)->only(['index', 'store', 'update', 'destroy']);

    });

    Route::middleware([
        'auth.token',
        'store.keys',
        'guest.app.validation',
        'resource.links',
        'nodifi.services',
        'wildcard.include',
    ])->group(function () {
        JsonApi::register('v1')->defaultController(JsonApiController::class)->routes(function ($api) {
            // CORE ---------------------------------------------------------------------------------------
            $api->resource('users')->controller(UsersController::class)->relationships(function ($relation) {
                $relation->hasMany('owned-applications');
                $relation->hasMany('applications');
                $relation->hasMany('groups');
                $relation->hasMany('roles');
                $relation->hasOne('user-setting');
                $relation->hasMany('quote-settings');
                $relation->hasMany('committed-commitments');
                $relation->hasMany('committer-commitments');
            });

            $api->resource('roles')->relationships(function ($relation) {
                $relation->hasMany('users');
                $relation->hasMany('assignees');
                $relation->hasMany('assigners');
            })->readOnly();

            $api->resource('groups')->relationships(function ($relation) {
                $relation->hasMany('applications');
                $relation->hasMany('users');
                $relation->hasMany('creator', 'users');
                $relation->hasMany('themes');
                $relation->hasOne('organisation');
                $relation->hasOne('active-theme', 'theme');
                $relation->hasOne('parent', 'groups');
                $relation->hasMany('children', 'groups');
                $relation->hasMany('event-logs');
                $relation->hasOne('active-email-theme', 'theme');
            });

            $api->resource('organisations')->relationships(function ($relation) {
                $relation->hasMany('themes');
                $relation->hasMany('groups');
            });

            $api->resource('themes')->relationships(function ($relation) {
                $relation->hasOne('organisation');
                $relation->hasMany('groups');
            })->readOnly();

            // FAM ------------------------------------------------------------------------------------------

            // FAM REFERENCE ------------------------------------------------------------------------------------------
            $api->resource('visas')->readOnly();

            $api->resource('kinds')->relationships(function ($relation) {
                $relation->hasMany('loans');
                $relation->hasMany('people');
                $relation->hasMany('businesses');
                $relation->hasMany('purchases');
                $relation->hasMany('assets');
                $relation->hasMany('liabilities');
                $relation->hasMany('incomes');
                $relation->hasMany('expenses');
                $relation->hasMany('references');
                $relation->hasMany('parts');
                $relation->hasOne('parent', 'kinds');
                $relation->hasMany('children', 'kinds');
            })->readOnly();

            $api->resource('fields')->relationships(function ($relation) {
                $relation->hasMany('validations');
                $relation->hasMany('validation-rules');
                $relation->hasMany('flows');
            })->readOnly();

            $api->resource('validation-rules')->relationships(function ($relation) {
                $relation->hasMany('validations');
                $relation->hasOne('field');
                $relation->hasMany('flows');
            })->readOnly();

            $api->resource('validations')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasOne('validation-rule');
                $relation->hasOne('field');
                $relation->hasOne('validatable');
            })->readOnly();

            $api->resource('calculations')->relationships(function ($relation) {
                $relation->hasOne('application');
            })->readOnly();

            $api->resource('user-settings')->relationships(function ($relation) {
                $relation->hasOne('owner');
            });

            $api->resource('quote-settings')->controller(QuoteSettingsController::class)->relationships(function ($relation) {
                $relation->hasOne('owner');
                $relation->hasOne('quote');
            });

            $api->resource('quotes')->relationships(function ($relation) {
                $relation->hasOne('source');
            });

            $api->resource('softwares')->relationships(function ($relation) {
                $relation->hasMany('mappings');
            });

            $api->resource('mappings')->relationships(function ($relation) {
                $relation->hasOne('software');
                $relation->hasMany('mapping-results');
            });

            $api->resource('mapping-results')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasOne('mapping');
            });

            $api->resource('terms')->relationships(function ($relation) {
                $relation->hasMany('term-groups');
            });

            $api->resource('term-groups')->relationships(function ($relation) {
                $relation->hasMany('terms');
            });

            $api->resource('commitments')->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasMany('terms');
                $relation->hasMany('committed-people');
                $relation->hasMany('committed-businesses');
                $relation->hasMany('committed-users');
                $relation->hasOne('committer');
            });

            $api->resource('lenders')->relationships(function ($relation) {
                $relation->hasMany('lender-quote-algorithms');
                $relation->hasMany('lender-submissions');
            })->readOnly();

            $api->resource('lender-quote-algorithms')->relationships(function ($relation) {
                $relation->hasOne('lender');
            })->readOnly();

            $api->resource('assisters')->relationships(function ($relation) {
                $relation->hasMany('assister-submissions');
            })->readOnly();

            // Primary Objects
            // Only allow validation for FAM resources
            // NOTE: Unsure of how this will  affect the relationship routes
            Route::middleware(['resource.validate'])->group(function () use ($api) {
                // Primary Objects ----------------------------------------------------------------------
                $api->resource('applications')->controller(ApplicationsController::class)->relationships(function ($relation) {
                    $relation->hasMany('assets');
                    $relation->hasOne('loan');
                    $relation->hasOne('box');
                    $relation->hasMany('purchases');
                    $relation->hasMany('addresses');
                    $relation->hasMany('occupancies');
                    $relation->hasMany('people');
                    $relation->hasMany('businesses');
                    $relation->hasMany('references');
                    $relation->hasMany('validations');
                    $relation->hasMany('flow-statuses');
                    $relation->hasMany('step-statuses');
                    $relation->hasMany('parts');
                    $relation->hasMany('incomes');
                    $relation->hasMany('liabilities');
                    $relation->hasMany('expenses');
                    $relation->hasOne('owner');
                    $relation->hasMany('users');
                    $relation->hasOne('group');
                    $relation->hasOne('sub');
                    $relation->hasOne('bid');
                    $relation->hasMany('bid-lenders');
                    $relation->hasMany('leads');
                    $relation->hasOne('calculation');
                    $relation->hasOne('quote');
                    $relation->hasMany('mapping-results');
                    $relation->hasMany('file-notes');
                    $relation->hasMany('commitments');
                    $relation->hasMany('event-logs');
                    $relation->hasMany('assister-submissions');
                    $relation->hasMany('lender-submissions');
                });

                $api->resource('loans')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    // ! [FLEX1-569]
                    // $relation->hasMany('businesses');
                    // $relation->hasMany('people');
                    // $relation->hasMany('references');
                    $relation->hasMany('child-parts', 'childParts');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('people')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('incomes');
                    $relation->hasMany('assets');
                    $relation->hasMany('liabilities');
                    $relation->hasMany('expenses');
                    $relation->hasMany('occupancies');
                    $relation->hasMany('commitments');
                    $relation->hasMany('flow-statuses', 'flowStatuses');
                    // ! [FLEX1-569]
                    // $relation->hasMany('parent-businesses', 'businesses');
                    // $relation->hasMany('parent-loans', 'loans');
                    $relation->hasMany('parent-parts', 'parentParts');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('businesses')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('addresses');
                    $relation->hasMany('incomes');
                    $relation->hasMany('assets');
                    $relation->hasMany('liabilities');
                    $relation->hasMany('expenses');
                    $relation->hasMany('commitments');
                    $relation->hasMany('flow-statuses', 'flowStatuses');
                    // ! [FLEX1-569]
                    // $relation->hasMany('people');
                    // $relation->hasMany('businesses');
                    // $relation->hasMany('parent-businesses', 'businesses');
                    // $relation->hasMany('parent-loans', 'loans');
                    $relation->hasMany('parent-parts', 'parentParts');
                    $relation->hasMany('child-parts', 'childParts');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('references')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('address');
                    $relation->hasOne('kind');
                    $relation->hasMany('parent-parts', 'parentParts');
                    $relation->hasMany('validations');
                });

                $api->resource('parts')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('kind');
                    $relation->hasOne('parent');
                    $relation->hasOne('child');
                    $relation->hasMany('validations');
                });

                // Secondary Objects --------------------------------------------------------------------------------
                $api->resource('addresses')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('assets');
                    $relation->hasMany('businesses');
                    $relation->hasMany('expenses');
                    $relation->hasMany('incomes');
                    $relation->hasOne('location');
                    $relation->hasMany('occupancies');
                    $relation->hasMany('references');
                    $relation->hasMany('validations');
                });

                $api->resource('locations');

                $api->resource('occupancies')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('address');
                    $relation->hasOne('person');
                    $relation->hasMany('validations');
                });

                $api->resource('purchases')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('boxes')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('validations');
                });

                // Financial Objects ----------------------------------------------------------------------------------
                $api->resource('assets')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('businesses');
                    $relation->hasMany('people');
                    $relation->hasOne('address');
                    $relation->hasMany('incomes');
                    $relation->hasMany('liabilities');
                    $relation->hasMany('expenses');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('liabilities')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('businesses');
                    $relation->hasMany('people');
                    $relation->hasMany('assets');
                    $relation->hasMany('expenses');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('incomes')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('businesses');
                    $relation->hasMany('people');
                    $relation->hasOne('address');
                    $relation->hasMany('assets');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('expenses')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('businesses');
                    $relation->hasMany('people');
                    $relation->hasOne('address');
                    $relation->hasMany('assets');
                    $relation->hasMany('liabilities');
                    $relation->hasOne('kind');
                    $relation->hasMany('validations');
                });

                $api->resource('bids')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('bid-lenders');
                    $relation->hasMany('validations');
                });

                $api->resource('bid-lenders')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('bid');
                    $relation->hasMany('validations');
                });

                $api->resource('subs')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasMany('validations');
                });

                $api->resource('leads')->controller(LeadsController::class)->relationships(function ($relation) {
                    $relation->hasOne('application');
                });

                $api->resource('file-notes')->relationships(function ($relation) {
                    $relation->hasOne('application');
                });

                $api->resource('events')->relationships(function ($relation) {
                    $relation->hasMany('event-logs');
                });

                $api->resource('event-logs')->relationships(function ($relation) {
                    $relation->hasOne('event');
                    $relation->hasOne('user');
                    $relation->hasOne('group');
                    $relation->hasOne('application');
                    $relation->hasOne('flow');
                });

                $api->resource('lender-submissions')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('lender');
                    $relation->hasMany('validations');
                });

                $api->resource('assister-submissions')->relationships(function ($relation) {
                    $relation->hasOne('application');
                    $relation->hasOne('assister');
                });
            });

            // FLEX -----------------------------------------------------------------------------------------
            $api->resource('blocks')->relationships(function ($relation) {
                $relation->hasOne('step');
                $relation->hasOne('component');
                $relation->hasOne('space');
                $relation->hasMany('settings');
                $relation->hasMany('subscriptions');
            })->readOnly();

            $api->resource('components')->relationships(function ($relation) {
                $relation->hasMany('blocks');
            })->readOnly();

            $api->resource('flows')->relationships(function ($relation) {
                $relation->hasMany('steps');
                $relation->hasMany('statuses', 'flow-statuses');
                $relation->hasMany('step-statuses');
                $relation->hasMany('validation-rules');
                $relation->hasMany('fields');
                $relation->hasMany('event-logs');
            })->readOnly();

            $api->resource('flow-statuses')->controller(FlowStatusController::class)->relationships(function ($relation) {
                $relation->hasOne('application');
                $relation->hasOne('flow');
                $relation->hasMany('step-statuses');
                $relation->hasOne('entity');
            });

            $api->resource('layouts')->relationships(function ($relation) {
                $relation->hasMany('steps');
                $relation->hasMany('spaces');
            })->readOnly();

            $api->resource('settings')->relationships(function ($relation) {
                $relation->hasOne('block');
            })->readOnly();

            $api->resource('spaces')->relationships(function ($relation) {
                $relation->hasMany('blocks');
                $relation->hasMany('layouts');
            })->readOnly();

            $api->resource('steps')->relationships(function ($relation) {
                $relation->hasOne('flow');
                $relation->hasOne('layout');
                $relation->hasMany('blocks');
                $relation->hasMany('statuses', 'step-statuses');
            })->readOnly();

            $api->resource('step-statuses')->relationships(function ($relation) {
                $relation->hasOne('flow-status');
                $relation->hasOne('step');
                // ! see note on model
                // $relation->hasOne('flow');
                // $relation->hasOne('application');
            });

            $api->resource('subscriptions')->relationships(function ($relation) {
                $relation->hasMany('blocks');
            })->readOnly();
        });
    });
});
