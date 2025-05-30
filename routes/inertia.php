<?php

use App\Csp\NodifiPolicy;
use App\Features\Scenario;
use App\Features\TickNFlick;
use App\Http\Controllers\Api\AccessibleGroupsController;
use App\Http\Controllers\Api\AccessibleUsersController;
use App\Http\Controllers\Api\ApplicationLendersController;
use App\Http\Controllers\Api\ApplicationStatusController;
use App\Http\Controllers\Api\NodifiServicesController;
use App\Http\Controllers\Auth\ConfirmTwoFactorAndLogInController;
use App\Http\Controllers\Auth\SetupTwoFactorAuthenticationController;
use App\Http\Controllers\Pages\AbnLookupController;
use App\Http\Controllers\Pages\AmortisationCalculatorController;
use App\Http\Controllers\Pages\ApplicationController;
use App\Http\Controllers\Pages\ApplicationFlowController;
use App\Http\Controllers\Pages\Applications\ApplicationFilesController;
use App\Http\Controllers\Pages\Applications\ArchiveApplicationController;
use App\Http\Controllers\Pages\Applications\CloneApplicationController;
use App\Http\Controllers\Pages\Applications\CloseApplicationController;
use App\Http\Controllers\Pages\Applications\InviteApplicantController;
use App\Http\Controllers\Pages\Applications\LoanSpecificDetailsController;
use App\Http\Controllers\Pages\Applications\PrintApplicationController;
use App\Http\Controllers\Pages\Applications\StatusStageController;
use App\Http\Controllers\Pages\Applications\SubmitApplicationController;
use App\Http\Controllers\Pages\Applications\UnarchiveApplicationController;
use App\Http\Controllers\Pages\Applications\WithdrawApplicationController;
use App\Http\Controllers\Pages\BasCalculatorController;
use App\Http\Controllers\Pages\BrokerHubController;
use App\Http\Controllers\Pages\ContactPageController;
use App\Http\Controllers\Pages\CreateApplicationController;
use App\Http\Controllers\Pages\CreateCoPilotController;
use App\Http\Controllers\Pages\CreateCreditPaperController;
use App\Http\Controllers\Pages\CreateReferralController;
use App\Http\Controllers\Pages\CreditPaperController;
use App\Http\Controllers\Pages\DashboardController;
use App\Http\Controllers\Pages\Documents\BrokerageAndOriginationFeeInvoice;
use App\Http\Controllers\Pages\EquifaxController;
use App\Http\Controllers\Pages\FinancialScorecardController;
use App\Http\Controllers\Pages\GlassGuidePageController;
use App\Http\Controllers\Pages\HomePageController;
use App\Http\Controllers\Pages\IndexPageController;
use App\Http\Controllers\Pages\MarketplaceController;
use App\Http\Controllers\Pages\NewReferralController;
use App\Http\Controllers\Pages\NodifiToolsController;
use App\Http\Controllers\Pages\PropertyDevelopmentFundingWorksheetController;
use App\Http\Controllers\Pages\QuoteController;
use App\Http\Controllers\Pages\ReferralHubsController;
use App\Http\Controllers\Pages\ScenarioController;
use App\Http\Controllers\Pages\ServicingCalculatorController;
use App\Http\Controllers\Pages\Settings\GroupLogoController;
use App\Http\Controllers\Pages\Settings\GroupPageController;
use App\Http\Controllers\Pages\Settings\GroupThemeController;
use App\Http\Controllers\Pages\Settings\GroupWidgetController;
use App\Http\Controllers\Pages\Settings\TwoFactorPageController;
use App\Http\Controllers\Pages\Settings\UserDefaultGroupController;
use App\Http\Controllers\Pages\Settings\UserPageController;
use App\Http\Controllers\Pages\SimpleKycController;
use App\Http\Controllers\Pages\SmsWidgetController;
use App\Http\Controllers\Pages\StatementOfPositionController;
use App\Http\Controllers\Pages\SystemManagementController;
use App\Http\Controllers\Pages\TickFlickController;
use App\Http\Controllers\Pages\WeightedAverageLeaseExpiryController;
use App\Http\Controllers\Pages\YTDPayCalculatorController;
use App\Http\Controllers\PrivacyDisclosureController;
use App\Http\Controllers\ValidCreditLicenseController;
use Illuminate\Support\Facades\Route;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;
use Laravel\Sanctum\Http\Controllers\CsrfCookieController;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Spatie\Csp\AddCspHeaders;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::get('/two-factor-setup', SetupTwoFactorAuthenticationController::class)->name('two-factor.setup');
Route::post('/two-factor-confirm', ConfirmTwoFactorAndLogInController::class)->name('two-factor.confirm-setup');

Route::middleware(
    PreventAccessFromCentralDomains::class,
    'auth',
    'throttle:tenant',
    AddCspHeaders::class . ':' . NodifiPolicy::class,
)->group(function () {
    Route::name('inertia.')->group(function () {
        /**
         * ======================================================================
         * HOME & DASHBOARD ROUTES
         * ======================================================================
         */
        Route::get('/', IndexPageController::class)->name('index');
        Route::get('/home', HomePageController::class)->name('home');
        Route::get('/contacts', ContactPageController::class)->name('contacts');

        /**
         * ======================================================================
         * CREDIT PAPER & SCENARIO ROUTES
         * ======================================================================
         */
        Route::get('credit-paper', CreditPaperController::class)->name('credit-papers');
        Route::get('credit-paper/create', CreateCreditPaperController::class)->name('credit-paper');
        Route::get('scenarios/{application:guid}/convert', [ScenarioController::class, 'showConvert'])
            ->name('scenarios.convert.show')
            ->middleware(EnsureFeaturesAreActive::using(Scenario::class));
        Route::put('scenarios/{application:guid}/convert', [ScenarioController::class, 'convert'])
            ->name('scenarios.convert.update')
            ->middleware(EnsureFeaturesAreActive::using(Scenario::class));
        Route::resource('scenarios', ScenarioController::class)->only([
            'index',
            'create',
            'store',
        ])->middleware(EnsureFeaturesAreActive::using(Scenario::class));
        Route::resource('tickflick', TickFlickController::class)->only([
            'index',
            'store',
        ])->middleware(EnsureFeaturesAreActive::using(TickNFlick::class));

        /**
         * ======================================================================
         * QUOTE MANAGEMENT ROUTES
         * ======================================================================
         */
        Route::get('quotes{path}', [QuoteController::class, 'index'])->name('quotes')->where(['path' => '.*']);

        /**
         * ======================================================================
         * APPLICATION ROUTES
         * ======================================================================
         */
        Route::get('applications/startapp/{quoteSetting:id}', [CreateApplicationController::class, 'convertQuoteSetting'])->name('applications.create.quote-setting');
        Route::get('applications/create', [CreateApplicationController::class, 'create'])->name('applications.create');
        Route::post('applications/create', [CreateApplicationController::class, 'store'])->name('applications.store');
        Route::get('applications/drafts', [ApplicationController::class, 'drafts'])->name('applications.drafts');
        Route::get('applications/submissions', [ApplicationController::class, 'submissions'])->name('applications.submissions');
        Route::get('applications/settled', [ApplicationController::class, 'settled'])->name('applications.settled');
        Route::get('applications/lost', [ApplicationController::class, 'lost'])->name('applications.lost');
        Route::get('applications/archived', [ApplicationController::class, 'archived'])->name('applications.archived');
        Route::get('applications/{application:guid}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::get('applications/{application:guid}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
        Route::get('applications/{application:guid}/lender', [ApplicationController::class, 'lenderFlow'])->name('applications.lender');

        /**
         * ======================================================================
         * APPLICATION DETAIL ROUTES
         * ======================================================================
         */
        Route::get('applications/{application:guid}/people', [ApplicationController::class, 'people'])->name('applications.people');
        Route::get('applications/{application:guid}/roles', [ApplicationController::class, 'roles'])->name('applications.roles');
        Route::get('applications/{application:guid}/assets', [ApplicationController::class, 'assets'])->name('applications.assets');
        Route::get('applications/{application:guid}/expenses', [ApplicationController::class, 'expenses'])->name('applications.expenses');
        Route::get('applications/{application:guid}/purchases', [ApplicationController::class, 'purchases'])->name('applications.purchases');
        Route::get('applications/{application:guid}/references', [ApplicationController::class, 'references'])->name('applications.references');
        Route::get('applications/{application:guid}/services', [ApplicationController::class, 'services'])->name('applications.services');

        /**
         * ======================================================================
         * LOAN MANAGEMENT ROUTES
         * ======================================================================
         */
        Route::get('applications/{application:guid}/loan-details', [ApplicationController::class, 'loanDetails'])->name('applications.loan-details');
        Route::get('applications/{application:guid}/loan-calculator', [ApplicationController::class, 'loanCalculator'])->name('applications.loan-calculator');
        Route::get('applications/{application:guid}/loan-calculator/amortisation-calculator', AmortisationCalculatorController::class)
            ->name('applications.amortisation-calculator');

        /**
         * ======================================================================
         * APPLICATION DOCUMENT & MANAGEMENT ROUTES
         * ======================================================================
         */
        Route::get('applications/{application:guid}/documents', [ApplicationController::class, 'documents'])->name('applications.documents');
        Route::post('applications/{application:guid}/clone', CloneApplicationController::class)->name('applications.clone');
        Route::post('applications/{application:guid}/archive', ArchiveApplicationController::class)->name('applications.archive');
        Route::post('applications/{application:guid}/unarchive', UnarchiveApplicationController::class)->name('applications.unarchive');
        Route::get('applications/{application:guid}/print', PrintApplicationController::class)->name('applications.print');
        Route::get('applications/{application:guid}/files', ApplicationFilesController::class)->name('applications.files');

        /**
         * ======================================================================
         * APPLICATION WORKFLOW ROUTES
         * ======================================================================
         */
        Route::put('applications/{application:guid}/invite', InviteApplicantController::class)->name('applications.invite');
        Route::put('applications/{application:guid}/submit', SubmitApplicationController::class)->name('applications.submit');
        Route::get('applications/{application:guid}/withdraw', [WithdrawApplicationController::class, 'show'])->name('applications.withdraw.show');
        Route::post('applications/{application:guid}/withdraw', WithdrawApplicationController::class)->name('applications.withdraw');
        Route::post('applications/{application:guid}/close', CloseApplicationController::class)->name('applications.close');
        Route::post('applications/{application:guid}/status-stage', StatusStageController::class)->name('applications.statusstage');
        Route::post('applications/{application:guid}/loan-specific-details', LoanSpecificDetailsController::class)->name('applications.loanspecificdetails');

        /**
         * ======================================================================
         * INVOICE & FINANCIAL DOCUMENT ROUTES
         * ======================================================================
         */
        Route::get('applications/{application:guid}/tax-invoice-request', [ApplicationController::class, 'taxInvoiceRequest'])->name('applications.tax-invoice-request');
        Route::get('applications/{application:guid}/brokerage-and-origination-invoice', [ApplicationController::class, 'brokerageAndOriginationInvoice'])->name('applications.brokerage-and-origination-invoice');

        /**
         * ======================================================================
         * APPLICATION V2 ROUTES
         * ======================================================================
         */
        Route::get('v2/applications/{application:guid}{path?}', ApplicationFlowController::class)->where('path', '.*')->name('applications.v2.show');

        /**
         * ======================================================================
         * COMMUNICATION ROUTES
         * ======================================================================
         */
        Route::get('applications/{application:guid}/sms-widget', SmsWidgetController::class)->name('applications.sms-widget');

        /**
         * ======================================================================
         * REFERRAL & MARKETPLACE ROUTES
         * ======================================================================
         */
        Route::get('referral-hubs{path?}', ReferralHubsController::class)->where('path', '.*')->name('referral-hubs');
        Route::get('marketplace{path?}', MarketplaceController::class)->where('path', '.*')->name('marketplace');
        Route::get('create-copilot{path?}', CreateCoPilotController::class)->where('path', '.*')->name('create-copilot');
        Route::get('create-referral{path?}', CreateReferralController::class)->where('path', '.*')->name('create-referral');

        /**
         * ======================================================================
         * DASHBOARD ROUTES
         * ======================================================================
         */
        Route::get('dashboard{path?}', DashboardController::class)->where('path', '.*')->name('dashboard');

        /**
         * ======================================================================
         * SETTINGS ROUTES
         * ======================================================================
         */
        Route::name('settings.')->group(function () {
            Route::get('settings/user', UserPageController::class)->name('user');
            Route::put('settings/user/default-group', UserDefaultGroupController::class)->name('user.default-group.update');
            Route::get('settings/group', [GroupPageController::class, 'index'])->name('group.index');
            Route::get('settings/group/{group}', GroupPageController::class)->name('group');
            Route::get('/settings/user/two-factor-authentication', [TwoFactorPageController::class, 'store'])->middleware(['auth', 'password.confirm'])->name('user.two-factor-authentication');
            Route::post('/settings/user/verify-two-factor', [TwoFactorPageController::class, 'verify'])->middleware(['auth', 'password.confirm'])->name('user.verify-two-factor');
            Route::delete('/settings/user/two-factor-authentication', [TwoFactorPageController::class, 'delete'])->middleware(['auth', 'password.confirm'])->name('user.two-factor-authentication.delete');
            Route::put('settings/group/{group}/widget', [GroupWidgetController::class, 'update'])->name('group.widget.update');
            Route::post('/settings/group/{group}/logo', [GroupLogoController::class, 'store'])->name('group.logo.store');
            Route::delete('/settings/group/{group}/logo', [GroupLogoController::class, 'delete'])->name('group.logo.destroy');
            Route::put('/settings/group/{group}/theme', [GroupThemeController::class, 'update'])->name('group.theme.update');

            Route::get('settings/user/two-factor-authentication', [TwoFactorPageController::class, 'index'])->name('user.two-factor-authentication.index');
            Route::post('settings/user/two-factor-authentication', [TwoFactorPageController::class, 'store'])->name('user.two-factor-authentication.store');
            Route::delete('settings/user/two-factor-authentication', [TwoFactorPageController::class, 'delete'])->name('user.two-factor-authentication.delete');
        });

        /**
         * ======================================================================
         * TOOLS ROUTES
         * ======================================================================
         */
        Route::get('tools', NodifiToolsController::class)->name('tools');
        Route::get('glass-guide', GlassGuidePageController::class)->name('glass-guide');
        Route::get('abn-lookup', AbnLookupController::class)->name('abn-lookup');
        Route::get('broker-hub{path}', BrokerHubController::class)->where('path', '.*')->name('broker-hub');
        Route::get('servicing-calculator', [ServicingCalculatorController::class, 'index'])->name('servicing-calculator.index');
        Route::get('simplekyc{path?}', SimpleKycController::class)->where('path', '.*')->name('simplekyc');
        Route::get('equifax{path?}', EquifaxController::class)->where('path', '.*')->name('equifax');
        Route::get('ytd-pay-calculator', YTDPayCalculatorController::class)->name('ytd-pay-calculator');
        Route::get('bas-calculator', BasCalculatorController::class)->name('bas-calculator');
        Route::get('statement-of-position', StatementOfPositionController::class)->name('statement-of-position');
        Route::get('financial-scorecard', FinancialScorecardController::class)->name('financial-scorecard');
        Route::get('property-development-funding-worksheet', PropertyDevelopmentFundingWorksheetController::class)->name('property-development-funding-worksheet');
        Route::get('weighted-average-lease-expiry', WeightedAverageLeaseExpiryController::class)->name('weighted-average-lease-expiry');
        Route::get('system-management/{path?}', SystemManagementController::class)->where('path', '.*')->name('system-management');
        Route::get('new-referral', NewReferralController::class)->name('new-referral');

        /**
         * ======================================================================
         * DOCUMENT DOWNLOAD ROUTES
         * ======================================================================
         */
        Route::get('brokerage-and-origination-invoice/download', BrokerageAndOriginationFeeInvoice\DownloadDocumentController::class)
            ->name('brokerage-and-origination-invoice.download');
        Route::get('brokerage-and-origination-invoice/preview', BrokerageAndOriginationFeeInvoice\PreviewDocumentController::class)
            ->name('brokerage-and-origination-invoice.preview');
    });

    /**
     * ======================================================================
     * API ROUTES (SANCTUM)
     * ======================================================================
     */
    Route::prefix('api/v2')->name('api.v2.')->group(function () {
        Route::get('/csrf-cookie', [CsrfCookieController::class, 'show'])->name('csrf-cookie');

        Route::get('accessible-users', AccessibleUsersController::class)->name('accessible-users');
        Route::get('accessible-groups', AccessibleGroupsController::class)->name('accessible-groups');
        Route::get('application-status-map', ApplicationStatusController::class)->name('application-status-map');
        Route::get('application-lenders', ApplicationLendersController::class)->name('application-lenders');
        Route::post('applications/{application:guid}/valid-credit-license', ValidCreditLicenseController::class)->name('applications.valid-credit-license');
        Route::post('{application:guid}/people/{person}/privacy-disclosures', [PrivacyDisclosureController::class, 'store'])->name('people.privacy-disclosures.store');
        Route::post('{serviceName}', [NodifiServicesController::class, 'run'])->name('run-service');
    })->middleware(EnsureFrontendRequestsAreStateful::class);
});
