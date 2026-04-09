<?php

use App\AccountSettings\Group\Http\Controllers as Group;
use App\AccountSettings\Integrations\Http\Controllers as Integrations;
use App\AccountSettings\Integrations\Http\Middleware\AuthoriseIntegrations;
use App\Actions\ServicingCalculator\CalculateServiceability;
use App\ApplicationForms\AssetsAndLiabilities\Http\Controllers as AssetsAndLiabilities;
use App\ApplicationForms\AssetsAndLiabilities\Http\Controllers\GetUnmappedLiabilitiesController;
use App\ApplicationForms\AssetsAndLiabilities\Http\Middleware\InvestmentPropertyAsset;
use App\ApplicationForms\AssetsAndLiabilities\Http\Middleware\OwnerOccupiedPropertyAsset;
use App\ApplicationForms\Businesses\Controllers as Businesses;
use App\ApplicationForms\CommercialAsset\EntityStructure\Http\Controllers as CommercialAssetEntityStructure;
use App\ApplicationForms\CommercialScenarios\Controllers as CommercialScenarios;
use App\ApplicationForms\CommercialScenarios\Controllers\Facilities;
use App\ApplicationForms\CommercialScenarios\Controllers\Securities;
use App\ApplicationForms\CreditPapers\Controllers as CreditPapers;
use App\ApplicationForms\Enquiry\Controllers as Enquiry;
use App\ApplicationForms\Enquiry\Controllers\GetCommercialLendersController;
use App\ApplicationForms\EntityStructure\Controllers as EntityStructure;
use App\ApplicationForms\Expenses\Controllers as Expenses;
use App\ApplicationForms\Feasibility\Controllers\GetBusinessCalculatorController;
use App\ApplicationForms\Feasibility\Controllers\GetFeasibilityController;
use App\ApplicationForms\Feasibility\Controllers\GetPeopleCalculatorController;
use App\ApplicationForms\Http\Controllers\GetAvailableContactsController;
use App\ApplicationForms\Http\Controllers\GetAvailableEntityStructureOrganisationsController;
use App\ApplicationForms\Incomes\Controllers as Incomes;
use App\ApplicationForms\Middleware\AuthorizeApplicationForms;
use App\ApplicationForms\People\Controllers as People;
use App\ApplicationForms\People\Middleware\AuthorizeBusinessDetails;
use App\ApplicationForms\PreferencesAndPriorities\Controllers as PreferencesAndPriorities;
use App\ApplicationForms\References\Controllers as References;
use App\ApplicationForms\RoleTree\Controllers as RoleTree;
use App\Autograb\Http\Controllers\GetFacetsController;
use App\Autograb\Http\Controllers\GetVehicleByRegoController;
use App\Autograb\Http\Controllers\GetVehicleByVinController;
use App\Autograb\Http\Controllers\GetVehicleController;
use App\Autograb\Http\Controllers\GetVehiclePhotosController;
use App\Autograb\Http\Controllers\PredictValuationController;
use App\Autograb\Http\Controllers\SearchVehiclesController;
use App\BankStatements\Http\Controllers as BankStatements;
use App\BankStatements\Http\Middleware\BankStatementsBasicAuth;
use App\Calculators\BusinessActivityStatements\Controllers\CalculateBasController;
use App\Calculators\BusinessActivityStatements\Controllers\DownloadBasController;
use App\Calculators\Controllers\CalculatorApplicantsController;
use App\Calculators\Controllers\CalculatorController;
use App\Calculators\FinancialScorecards\Controllers as FinancialScorecards;
use App\Calculators\LoanCalculators\Controllers as LoanCalculators;
use App\Calculators\LoanCalculators\Controllers\DownloadAmortisationScheduleCsvController;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Controllers\CalculatePropertyDevelopmentFundingWorksheetController;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Controllers\DownloadPropertyDevelopmentFundingWorksheetController;
use App\Calculators\StatementsOfPosition\Controllers\CalculateStatementOfPositionController;
use App\Calculators\StatementsOfPosition\Controllers\DownloadStatementOfPositionController;
use App\Calculators\StatementsOfPosition\Controllers\PrefillPersonAssetsLiabilitiesController;
use App\Calculators\StructuredPayments\Controllers\CalculateStructuredPaymentsController;
use App\Calculators\StructuredPayments\Controllers\CreateOrUpdateStructuredPaymentsController;
use App\Calculators\StructuredPayments\Controllers\DownloadStructuredPaymentsCsvController;
use App\Calculators\StructuredPayments\Controllers\DownloadStructuredPaymentsPdfController;
use App\Calculators\StructuredPayments\Controllers\GetStructuredPaymentPeriodsController;
use App\Calculators\StructuredPayments\Controllers\GetStructuredPaymentsController;
use App\Calculators\StructuredPayments\Controllers\UpdateLoanFromLoanCalculatorController;
use App\Calculators\WALE\Controllers\CalculateWaleController;
use App\Calculators\WALE\Controllers\DownloadWaleController;
use App\Calculators\YearToDateWages\Controllers\CalculateYearToDateWageController;
use App\ClientPortal\Http\Controllers as ClientPortal;
use App\Crm\Collections\Http\Controllers as Collections;
use App\Crm\Dashboard\Http\Controllers as Dashboard;
use App\Crm\Deals\Http\Controllers as Deals;
use App\Crm\Enums\ScratchpadEntityType;
use App\Crm\Http\Controllers as Crm;
use App\Crm\Http\Middleware\AuthorizeCrmEntity;
use App\Crm\Http\Middleware\AuthorizeScratchpadEntity;
use App\Crm\Http\Middleware\RequireCrmAccess;
use App\Crm\Individuals\Http\Controllers as Individuals;
use App\Crm\Organisations\Http\Controllers as Organisations;
use App\Crm\Todos\Http\Controllers\CreateTodoController;
use App\Crm\Todos\Http\Controllers\DeleteTodoController;
use App\Crm\Todos\Http\Controllers\GetTodosController;
use App\Crm\Todos\Http\Controllers\ToggleTodoController;
use App\DocumentCollection\Http\Controllers as DocumentCollection;
use App\DocumentCollection\Http\Controllers\CustomerPortal as CustomerPortalDocumentCollection;
use App\Enablement\DirectIntegrations\Http\Controllers as DirectIntegrations;
use App\Enablement\DirectIntegrations\Http\Middleware\ResolveCurrentDirectIntegration;
use App\Enablement\DirectIntegrations\Http\Middleware\ResolveLenderSpecifics;
use App\Enablement\Http\Controllers as Enablement;
use App\Enablement\Quotes\Http\Controllers as EnablementQuotes;
use App\Enums\ClientApi\Scope;
use App\Equifax\Controllers\BeneficialOwnerController;
use App\Equifax\Controllers\CompanyFileCurrentController;
use App\Equifax\Controllers\DownloadReportsCsvController;
use App\Equifax\Controllers\EnableGroupEquifaxReportingController;
use App\Equifax\Controllers\EquifaxApplyController;
use App\Equifax\Controllers\GetApplicationApplyReportController;
use App\Equifax\Controllers\GetApplicationBusinessReportController;
use App\Equifax\Controllers\GetApplicationEquifaxReportsController;
use App\Equifax\Controllers\GetApplicationPpsrReportController;
use App\Equifax\Controllers\GetEquifaxProductController;
use App\Equifax\Controllers\GetEquifaxReportController;
use App\Equifax\Controllers\GetOrganisationsController;
use App\Equifax\Controllers\ListEquifaxReportsController;
use App\Equifax\Controllers\PpsrController;
use App\Equifax\Controllers\ScoreSeekerController;
use App\Equifax\Controllers\SubmitApplicationApplyController;
use App\Equifax\Controllers\SubmitApplicationBusinessReportController;
use App\Equifax\Controllers\SubmitApplicationPpsrController;
use App\Equifax\Controllers\SummaryEquifaxReportsController;
use App\Equifax\Http\Middleware\AuthoriseEquifax;
use App\Features\FinancialAnalysisCommentary;
use App\Features\InternalUser;
use App\Http\Controllers\Api\Abr\SearchAbnController;
use App\Http\Controllers\Api\Abr\SearchAcnController;
use App\Http\Controllers\Api\Abr\SearchByNameController;
use App\Http\Controllers\Api\AccessibleGroupsController;
use App\Http\Controllers\Api\AccessibleUsersController;
use App\Http\Controllers\Api\Application\ArchiveApplicationController;
use App\Http\Controllers\Api\Application\BulkAssignApplicationsController;
use App\Http\Controllers\Api\Application\BulkUpdateApplicationStatusController;
use App\Http\Controllers\Api\Application\CreateApplicationController;
use App\Http\Controllers\Api\Application\CreateApplicationTemplateController;
use App\Http\Controllers\Api\Application\CreateSalesforceApplicationController;
use App\Http\Controllers\Api\Application\DuplicateApplicationController;
use App\Http\Controllers\Api\Application\GetApplicationAttributionController;
use App\Http\Controllers\Api\Application\GetApplicationController;
use App\Http\Controllers\Api\Application\GetApplicationsController;
use App\Http\Controllers\Api\Application\GetAvailableOwnersController;
use App\Http\Controllers\Api\Application\GetCustomerApplicationsController;
use App\Http\Controllers\Api\Application\GetCustomerBusinessApplicationController;
use App\Http\Controllers\Api\Application\GetCustomerIndividualApplicationController;
use App\Http\Controllers\Api\Application\SecuritiesController;
use App\Http\Controllers\Api\Application\SubmitCustomerApplicationController;
use App\Http\Controllers\Api\Application\SyncNodifiCrmContactWithMyCrmController;
use App\Http\Controllers\Api\Application\UpdateApplicationDescriptionController;
use App\Http\Controllers\Api\BrokerBibleController;
use App\Http\Controllers\Api\ConnectorsController;
use App\Http\Controllers\Api\ConnectorTypesController;
use App\Http\Controllers\Api\Document\BrokerageAndOriginationInvoice\SuggestedTargetController;
use App\Http\Controllers\Api\Document\ListDocumentsController;
use App\Http\Controllers\Api\Document\TaxInvoiceRequest\GetCustomerController;
use App\Http\Controllers\Api\GetFormulasController;
use App\Http\Controllers\Api\GetLendersController;
use App\Http\Controllers\Api\GetSystemNotificationsController;
use App\Http\Controllers\Api\GlassGuide\GlassGuideController;
use App\Http\Controllers\Api\Google\AddressDetailsController;
use App\Http\Controllers\Api\Google\AutocompleteController;
use App\Http\Controllers\Api\Groups\TeamMembersController;
use App\Http\Controllers\Api\KycSearchController;
use App\Http\Controllers\Api\Portal\GetPortalThemeController;
use App\Http\Controllers\Api\Quotes\QuotesController;
use App\Http\Controllers\Api\User\CurrentUser;
use App\Http\Controllers\Api\User\DefaultGroupUsersController;
use App\Http\Controllers\Api\User\GetImpersonatableUsersController;
use App\Http\Controllers\Api\User\StartImpersonationController;
use App\Http\Controllers\Api\User\StopImpersonationController;
use App\Http\Controllers\Auth\ResendTwoFactorController;
use App\Http\Controllers\Auth\ResetTwoFactorAuthenticationController;
use App\Http\Controllers\Auth\SetupTwoFactorAuthenticationController;
use App\Http\Controllers\Auth\ValidateResetPasswordTokenController;
use App\Http\Controllers\Documents\BrokerageAndOriginationFeeInvoice;
use App\Http\Controllers\KycApplicationController;
use App\Http\Controllers\KycLookupController;
use App\Http\Controllers\LenderResourceFilesController;
use App\Http\Middleware\DefaultHeaders;
use App\Insights\Http\Controllers as Insights;
use App\Leads\Http\Controllers\Api\CreateEmbrLeadController;
use App\Leads\Http\Controllers\Api\CreateLeadController;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\PartnerPortal\Referrals\Http\Controllers\CreateCoPilotController;
use App\PartnerPortal\Referrals\Http\Controllers\CreateReferralController;
use App\PartnerPortal\Referrals\Http\Controllers\GetApplicationNotesController;
use App\PartnerPortal\Referrals\Http\Controllers\GetReferralController;
use App\PartnerPortal\Referrals\Http\Controllers\GetTotalReferralsController;
use App\PartnerPortal\Referrals\Http\Controllers\ListReferralsController;
use App\Quotes\Http\Controllers\GetStandaloneQuotesController;
use App\ReferralHubs\Http\Controllers\Agreement\ExecuteReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\Agreement\GetReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\Agreement\SendReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\GetLatestAgreementForGroupController;
use App\ReferralHubs\Http\Controllers\GetOwnedGroupReferrersController;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubAgreementsController;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubController;
use App\ReferralHubs\Http\Controllers\GetOwnedReferralHubGroupsController;
use App\ReferralHubs\Http\Controllers\GetPrivateIntroducerGroupsController;
use App\ReferralHubs\Http\Controllers\GetPrivateIntroducersController;
use App\ReferralHubs\Http\Controllers\GetReferralHubController;
use App\ReferralHubs\Http\Controllers\GetReferralHubsController;
use App\ReferralHubs\Http\Controllers\TerminateOwnedReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\ToggleOwnedReferralHubAvailabilityController;
use App\ReferralHubs\Http\Controllers\UpdateOwnedReferralHubAgreementController;
use App\ReferralHubs\Http\Controllers\UpdateOwnedReferralHubController;
use App\ReferralHubs\Http\Controllers\UpdateOwnedReferralHubSettingsController;
use App\SMS\Controllers as Sms;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

// Public unauthenticated routes.
Route::group([], function () {
    Route::post('reset-password/validate-token', ValidateResetPasswordTokenController::class)->name('reset-password.validate-token');

    Route::prefix('portal')->name('portal.')->group(function () {
        Route::get('theme', GetPortalThemeController::class)->name('theme');
    });

    Route::prefix('bank-statements')->name('bank-statements.')->group(function () {
        Route::post('/callback', BankStatements\BankStatementsCallbackController::class)
            ->middleware(BankStatementsBasicAuth::class)
            ->name('callback');

        Route::get('{hashId}/details', BankStatements\GetClientExperienceDetailsController::class)
            ->name('details');
    });

    Route::withoutMiddleware(['throttle:tenant', 'throttle:api'])
        ->middleware(['throttle:document-collection'])
        ->prefix('document-collection')
        ->name('document-collection.')
        ->group(function () {
            Route::get('{hashId}/details', DocumentCollection\GetClientExperienceDetailsController::class)->name('details');
            Route::post('{hashId}/upload', DocumentCollection\UploadDocumentController::class)->name('upload');
            Route::post('{hashId}/finish', DocumentCollection\FinishDocumentCollectionController::class)->name('finish');
        });
});

// Client credentials routes.
Route::middleware(['client', DefaultHeaders::class])->prefix('client')->name('client.')->group(function () {
    Route::prefix('groups')->name('groups.')->group(function () {
        Route::get('{group:id}/team-members', TeamMembersController::class)
            ->name('team-members')
            ->middleware('client:'.Scope::ReadTeamMembers->value);
    });

    Route::prefix('leads')->name('leads.')->group(function () {
        Route::post('/', CreateLeadController::class)
            ->name('create')
            ->middleware(['client:'.Scope::SubmitLeads->value]);
    });

    Route::prefix('embr')->name('embr.leads.')->group(function () {
        Route::post('/leads', CreateEmbrLeadController::class)
            ->name('create')
            ->middleware('client:'.Scope::SubmitLeads->value);
    });
});

Route::get('/two-factor-setup', SetupTwoFactorAuthenticationController::class)
    ->name('two-factor.setup')
    ->middleware('throttle:two-factor');

Route::post('/two-factor-resend', ResendTwoFactorController::class)
    ->name('two-factor.resend')
    ->middleware('throttle:two-factor-resend');

// Authenticated routes.
Route::middleware('auth:mycrm,api,sanctum')->group(function () {
    Route::prefix('address-search')->name('address-search.')->group(function () {
        Route::get('/address-details', AddressDetailsController::class)->name('address-details');
        Route::get('/autocomplete', AutocompleteController::class)->name('autocomplete');
    });

    Route::prefix('salesforce')->name('salesforce.')->group(function () {
        Route::post('/applications', CreateSalesforceApplicationController::class)->name('applications.store');
        Route::post('/contacts', SyncNodifiCrmContactWithMyCrmController::class)->name('contacts.store');
    });

    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', GetApplicationsController::class)->name('index');
        Route::post('/', CreateApplicationController::class)->name('store');
        Route::get('/customer', GetCustomerApplicationsController::class)->name('customer.index');
        Route::post('/credit-paper', CreateApplicationTemplateController::class)->name('credit-paper.store');

        Route::post('bulk/assign', BulkAssignApplicationsController::class)->name('bulk.assign');
        Route::post('bulk/update-status', BulkUpdateApplicationStatusController::class)->name('bulk.update-status');

        Route::middleware(AuthorizeApplicationForms::class)->group(function () {
            Route::get('{application:guid}', GetApplicationController::class)->name('show');
            Route::patch('{application:guid}/archive', ArchiveApplicationController::class)->name('archive');
            Route::patch('{application:guid}/description', UpdateApplicationDescriptionController::class)->name('description.update');
            Route::get('{application:guid}/available-owners', GetAvailableOwnersController::class)->name('available-owners');
            Route::get('{application:guid}/available-contacts', GetAvailableContactsController::class)->name('available-contacts');
            Route::get('{application:guid}/available-organisations', GetAvailableEntityStructureOrganisationsController::class)->name('available-organisations');
            Route::post('{application:guid}/duplicate', DuplicateApplicationController::class)->name('duplicate');
            Route::get('{application:guid}/calculators/{calculatorType}', CalculatorApplicantsController::class)->name('calculators.possible-applicants');
            Route::get('{application:guid}/attribution', GetApplicationAttributionController::class)->name('attribution');

            Route::prefix('{application:guid}/customer')->name('customer.')->group(function () {
                Route::get('business', GetCustomerBusinessApplicationController::class)->name('business-application');
                Route::get('individual', GetCustomerIndividualApplicationController::class)->name('individual-application');
                Route::post('submit-application', SubmitCustomerApplicationController::class)->name('submit-application');

                Route::prefix('document-collection')->name('document-collection.')->group(function () {
                    Route::get('/', CustomerPortalDocumentCollection\GetDocumentCollectionRequestController::class)->name('show');
                    Route::post('{documentCollectionRequest}/upload', CustomerPortalDocumentCollection\UploadDocumentCollectionRequestController::class)->name('upload');
                    Route::post('{documentCollectionRequest}/finish', CustomerPortalDocumentCollection\FinishDocumentCollectionController::class)->name('finish');
                });
            });

            Route::prefix('{application:guid}/insights')->name('insights.')->group(function () {
                Route::get('/', Insights\GetInsightsController::class)->name('index');
                Route::post('{insight:id}/hide', Insights\HideInsightController::class)->name('hide');
            });

            Route::prefix('{application:guid}/sms')->name('sms.')->group(function () {
                Route::get('/', Sms\GetSmsMessagesController::class)->name('index');
                Route::get('/available-recipients', Sms\GetAvailableRecipientsController::class)->name('available-recipients');
                Route::get('/templates', Sms\GetTemplatesController::class)->name('templates');
                Route::post('/send', Sms\SendSmsMessageController::class)->name('send');
            });

            Route::middleware(RequireCrmAccess::class)->prefix('{application:guid}/todos')->name('todos.')->group(function () {
                Route::get('/', GetTodosController::class)->name('index');
                Route::post('/', CreateTodoController::class)->name('store');
                Route::patch('{todo}', ToggleTodoController::class)->name('update');
                Route::delete('{todo}', DeleteTodoController::class)->name('destroy');
            });

            Route::post('{application:guid}/structured-payments/populate-loan', UpdateLoanFromLoanCalculatorController::class)
                ->name('structured-payments.populate-loan');

            Route::prefix('{application:guid}/forms')->name('forms.')->group(function () {
                Route::get('commercial-asset/entity-structure', CommercialAssetEntityStructure\GetRoleTreeController::class)->name('commercial-asset.entity-structure.index');

                Route::prefix('assets-liabilities')->name('assets-liabilities.')->group(function () {
                    Route::get('/', AssetsAndLiabilities\GetAssetsAndLiabilitiesController::class)->name('index');
                    Route::get('/businesses/{business:id}', AssetsAndLiabilities\GetBusinessAssetsAndLiabilitiesController::class)->name('business.show');
                    Route::get('/businesses/{business:id}/download', AssetsAndLiabilities\DownloadBusinessStatementOfPositionController::class)->name('business.download');
                    Route::get('/people/{person:id}', AssetsAndLiabilities\GetPersonAssetsAndLiabilitiesController::class)->name('people.show');
                    Route::get('/people/household/download', AssetsAndLiabilities\DownloadPersonStatementOfPositionController::class)->name('household.download');
                    Route::get('/people/{person:id}/download', AssetsAndLiabilities\DownloadPersonStatementOfPositionController::class)->name('person.download');

                    Route::post('/liabilities', AssetsAndLiabilities\CreateLiabilityController::class)->name('liabilities.store');
                    Route::get('/liabilities/unmapped', GetUnmappedLiabilitiesController::class)->name('liabilities.unmapped');
                    Route::get('/liabilities/{liability:id}', AssetsAndLiabilities\GetLiabilityController::class)->name('liabilities.show');
                    Route::patch('/liabilities/{liability:id}', AssetsAndLiabilities\UpdateLiabilityController::class)->name('liabilities.update');
                    Route::delete('/liabilities/{liability:id}', AssetsAndLiabilities\DeleteLiabilityController::class)->name('liabilities.destroy');

                    Route::post('/assets', AssetsAndLiabilities\CreateAssetController::class)->name('assets.store');
                    Route::get('/assets/{asset:id}', AssetsAndLiabilities\GetAssetController::class)->name('assets.show');
                    Route::patch('/assets/{asset:id}', AssetsAndLiabilities\UpdateAssetController::class)->name('assets.update');
                    Route::delete('/assets/{asset:id}', AssetsAndLiabilities\DeleteAssetController::class)->name('assets.destroy');

                    Route::middleware(OwnerOccupiedPropertyAsset::class)->prefix('owner-occupied-properties')->name('owner-occupied-properties.')->group(function () {
                        Route::post('/', AssetsAndLiabilities\CreateOwnerOccupiedPropertyController::class)->name('store');
                        Route::get('{asset:id}', AssetsAndLiabilities\GetOwnerOccupiedPropertyController::class)->name('show');
                        Route::patch('{asset:id}', AssetsAndLiabilities\UpdateOwnerOccupiedPropertyController::class)->name('update');
                    });

                    Route::middleware(InvestmentPropertyAsset::class)->prefix('investment-properties')->name('investment-properties.')->group(function () {
                        Route::post('/', AssetsAndLiabilities\CreateInvestmentPropertyController::class)->name('store');
                        Route::get('{asset:id}', AssetsAndLiabilities\GetInvestmentPropertyController::class)->name('show');
                        Route::patch('{asset:id}', AssetsAndLiabilities\UpdateInvestmentPropertyController::class)->name('update');
                    });
                });

                Route::prefix('businesses')->name('businesses.')->group(function () {
                    Route::get('{business:id}', Businesses\GetBusinessController::class)->name('show');
                    Route::patch('{business:id}', Businesses\UpdateBusinessController::class)->name('update');
                    Route::get('{business:id}/applicable-organisations', Businesses\GetApplicableOrganisationsController::class)->name('applicable-organisations');
                });

                Route::prefix('commercial-scenarios')->name('commercial-scenarios.')->group(function () {
                    Route::get('/', CommercialScenarios\GetScenariosController::class)->name('index');
                    Route::get('/primary', CommercialScenarios\GetPrimaryScenarioController::class)->name('primary');
                    Route::post('/', CommercialScenarios\CreateScenarioController::class)->name('store');
                    Route::get('{commercialScenario:id}', CommercialScenarios\GetScenarioController::class)->name('show');
                    Route::patch('{commercialScenario:id}', CommercialScenarios\UpdateScenarioController::class)->name('update');
                    Route::delete('/{commercialScenario:id}', CommercialScenarios\DeleteScenarioController::class)->name('destroy');
                    Route::post('/{commercialScenario:id}/duplicate', CommercialScenarios\DuplicateScenarioController::class)->name('duplicate');
                    Route::get('{commercialScenario:id}/available-borrowers', CommercialScenarios\GetAvailableBorrowersForScenarioEntity::class)->name('available-borrowers');
                    Route::post('{commercialScenario:id}/calculate-debt-servicing', CommercialScenarios\CalculateDebtServicingRatiosController::class)->name('calculate-debt-servicing');
                    Route::get('{commercialScenario:id}/available-securities-owners', CommercialScenarios\GetAvailableScenarioSecuritiesOwners::class)->name('available-securities-owners');
                    Route::post('{commercialScenario:id}/set-primary', CommercialScenarios\SetScenarioAsPrimaryController::class)->name('set-primary');

                    Route::prefix('/{commercialScenario:id}/commercial-scenario-entities')->name('commercial-scenario-entities.')->group(function () {
                        Route::post('/', CommercialScenarios\CreateScenarioEntityController::class)->name('store');
                        Route::get('{commercialScenarioEntity:id}', CommercialScenarios\GetScenarioEntityController::class)->name('show');
                        Route::delete('{commercialScenarioEntity:id}', CommercialScenarios\DeleteScenarioEntityController::class)->name('destroy');

                        Route::prefix('{commercialScenarioEntity:id}/facilities')->name('facilities.')->group(function () {
                            Route::post('/', Facilities\CreateOrUpdateScenarioFacilityController::class)->name('store');
                            Route::get('/{commercialScenarioFacility:id}', Facilities\GetScenarioFacilityController::class)->name('show');
                            Route::patch('/{commercialScenarioFacility:id}', Facilities\CreateOrUpdateScenarioFacilityController::class)->name('update');
                            Route::delete('/{commercialScenarioFacility:id}', Facilities\DeleteScenarioFacilityController::class)->name('destroy');
                            Route::post('/calculate-repayments', Facilities\CalculateScenarioFacilityRepaymentsController::class)->name('calculate-repayments');
                        });
                    });

                    Route::prefix('{commercialScenario:id}/securities')->name('securities.')->group(function () {
                        Route::post('/', Securities\CreateOrUpdateScenarioSecurityController::class)->name('store');
                        Route::get('/{commercialScenarioSecurity:id}', Securities\GetScenarioSecurityController::class)->name('show');
                        Route::patch('/{commercialScenarioSecurity:id}', Securities\CreateOrUpdateScenarioSecurityController::class)->name('update');
                        Route::delete('/{commercialScenarioSecurity:id}', Securities\DeleteScenarioSecurityController::class)->name('destroy');
                    });
                });

                Route::prefix('credit-papers')->name('credit-papers.')->group(function () {
                    Route::get('/', CreditPapers\GetCreditPapersController::class)->name('index');
                    Route::post('/', CreditPapers\CreateCreditPaperController::class)->name('store');
                    Route::get('{creditPaper:id}', CreditPapers\GetCreditPaperController::class)->name('show');
                    Route::patch('{creditPaper:id}', CreditPapers\UpdateCreditPaperController::class)->name('update');
                    Route::delete('{creditPaper:id}', CreditPapers\DeleteCreditPaperController::class)->name('destroy');
                    Route::get('{creditPaper:id}/export', CreditPapers\ExportCreditPaperController::class)->name('export');
                    Route::post('{creditPaper:id}/duplicate', CreditPapers\DuplicateCreditPaperController::class)->name('duplicate');
                    Route::get('{creditPaper:id}/group-users', CreditPapers\GetCreditPaperGroupUsersController::class)->name('group-users');
                });

                Route::prefix('calculators')->name('calculators.')->group(function () {
                    Route::get('/', [CalculatorController::class, 'index'])->name('index');
                    Route::post('/', [CalculatorController::class, 'store'])->name('store');
                    Route::get('/available-scorecards', FinancialScorecards\GetAvailableScorecardsController::class)->name('available-scorecards');
                    Route::get('{calculator:id}', [CalculatorController::class, 'show'])->name('show');
                    Route::patch('{calculator:id}', [CalculatorController::class, 'update'])->name('update');
                    Route::delete('{calculator:id}', [CalculatorController::class, 'destroy'])->name('destroy');
                });

                Route::prefix('discovery')->name('discovery.')->group(function () {
                    Route::post('import-financial-scorecard', FinancialScorecards\ImportFinancialScorecardController::class)
                        ->name('import-financial-scorecard');

                    Route::get('financial-scorecard/{calculator:id}/financial-analysis', [FinancialScorecards\FinancialAnalysisController::class, 'show'])
                        ->name('financial-analysis.show');
                    Route::patch('financial-scorecard/{calculator:id}/financial-analysis', [FinancialScorecards\FinancialAnalysisController::class, 'update'])
                        ->name('financial-analysis.update');
                    Route::post('financial-scorecard/{calculator:id}/financial-analysis/indicative-valuation', FinancialScorecards\CalculateIndicativeValuation::class)
                        ->name('calculate-indicative-valuation');

                    Route::post('financial-scorecard/{calculator:id}/financial-analysis/{section}/generate-commentary', FinancialScorecards\GenerateFinancialAnalysisCommentaryController::class)
                        ->name('generate-financial-analysis-commentary')
                        ->middleware(EnsureFeaturesAreActive::using(FinancialAnalysisCommentary::class));

                    Route::post('financial-scorecard/{calculator:id}/apply-financial-scorecard-import', FinancialScorecards\ApplyFinancialScorecardImportController::class)
                        ->name('apply-financial-scorecard-import');
                });

                Route::prefix('enquiry')->name('enquiry.')->group(function () {
                    Route::get('/', Enquiry\GetEnquiryController::class)->name('index');
                    Route::patch('/', Enquiry\UpdateEnquiryController::class)->name('update');
                    Route::get('/commercial-entities', Enquiry\GetCommercialEntitiesController::class)->name('commercial-entities');
                    Route::get('/people', Enquiry\GetPeopleController::class)->name('people');

                    Route::prefix('key-contacts')->name('key-contacts.')->group(function () {
                        Route::post('/', Enquiry\KeyContacts\CreateKeyContactController::class)->name('store');
                        Route::get('{person:id}', Enquiry\KeyContacts\GetKeyContactController::class)->name('show');
                        Route::patch('{person:id}', Enquiry\KeyContacts\UpdateKeyContactController::class)->name('update');
                        Route::delete('{person:id}', Enquiry\KeyContacts\DeleteKeyContactController::class)->name('destroy');
                    });

                    Route::patch('business/{business:id}/make-primary', Enquiry\PrimaryBorrower\MakeEntityPrimaryBorrowerController::class)->name('business.make-primary');
                    Route::patch('individual/{person:id}/make-primary', Enquiry\PrimaryBorrower\MakeIndividualPrimaryBorrowerController::class)->name('individual.make-primary');
                });

                Route::prefix('expenses')->name('expenses.')->group(function () {
                    Route::get('/accommodation', Expenses\GetAccommodationExpensesController::class)->name('accommodation');
                    Route::patch('/accommodation/{expense:id}', Expenses\UpdateAccommodationExpenseController::class)->name('accommodation.update');
                    Route::delete('/accommodation/{expense:id}', Expenses\DeleteAccommodationExpensesController::class)->name('accommodation.destroy');
                    Route::get('/living', Expenses\GetLivingExpensesController::class)->name('living');
                    Route::patch('/living', Expenses\UpdateLivingExpenseController::class)->name('living.update');
                });

                Route::prefix('feasibility')->name('feasibility.')->group(function () {
                    Route::get('/', GetFeasibilityController::class)->name('index');
                    Route::get('businesses', GetBusinessCalculatorController::class)->name('businesses');
                    Route::get('people', GetPeopleCalculatorController::class)->name('people');

                    Route::patch('statement-of-position/people/{person:id}/prefill-input', PrefillPersonAssetsLiabilitiesController::class)
                        ->name('statement-of-position.people.prefill-input');
                });

                Route::prefix('incomes')->name('incomes.')->group(function () {
                    Route::get('/business/{business:id}', Incomes\GetBusinessIncomeController::class)->name('business.show');
                    Route::get('/people/{person:id}', Incomes\GetIncomeOverviewController::class)->name('people.show');
                    Route::post('/business/{business:id}/income', Incomes\CreateOrUpdateBusinessIncomeController::class)->name('business.income.store');
                    Route::post('/people/{person:id}/incomes', Incomes\CreateIncomeController::class)->name('people.incomes.store');
                    Route::patch('/people/{person:id}/incomes/{income:id}', Incomes\UpdateIncomeController::class)->name('people.incomes.update');
                    Route::get('/people/{person:id}/incomes/{income:id}', Incomes\GetIncomeController::class)->name('people.incomes.show');
                    Route::delete('/people/{person:id}/incomes/{income:id}', Incomes\DeleteIncomeController::class)->name('people.incomes.destroy');
                });

                Route::prefix('people')->name('people.')->group(function () {
                    Route::get('/', People\GetPeopleController::class)->name('index');
                    Route::post('/', People\CreatePersonController::class)->name('store');
                    Route::get('/applicants', People\GetApplicantsController::class)->name('applicants');
                    Route::get('/orphaned-people', People\GetOrphanedPeopleController::class)->name('orphaned-people');
                    Route::get('/addresses/{occupancy:id}', People\GetAddressController::class)->name('address');

                    Route::get('{person:id}', People\GetPersonController::class)->name('show');
                    Route::patch('{person:id}', People\UpdatePersonController::class)->name('update');
                    Route::patch('{person:id}/remove', People\RemovePersonController::class)->name('remove');

                    Route::middleware(AuthorizeBusinessDetails::class)->group(function () {
                        Route::get('{person:id}/business-details', People\GetBusinessDetailsController::class)->name('business-details');
                        Route::patch('{person:id}/business-details', People\UpdateBusinessDetailsController::class)->name('business-details.update');
                    });

                    Route::patch('{person:id}/change-role', People\ChangeRoleController::class)->name('change-role');
                    Route::get('{person:id}/copyable-addresses', People\GetCopyableAddressesController::class)->name('copyable-addresses');
                    Route::post('{person:id}/copy-address', People\CopyAddressController::class)->name('copy-address');
                    Route::get('{person:id}/copyable-address-histories', People\GetCopyableAddressHistoriesController::class)->name('copyable-address-histories');
                    Route::post('{person:id}/copy-address-history', People\CopyAddressHistoryController::class)->name('copy-address-history');
                    Route::get('{person:id}/addresses', People\GetAddressesForPersonController::class)->name('addresses.index');
                    Route::post('{person:id}/addresses', People\CreateAddressController::class)->name('addresses.store');
                    Route::patch('{person:id}/addresses/{occupancy:id}', People\UpdateAddressController::class)->name('addresses.update');
                    Route::delete('{person:id}/addresses/{occupancy:id}', People\DeleteAddressController::class)->name('addresses.destroy');
                    Route::get('{person:id}/expenses/accommodation', Expenses\GetAccommodationExpensesForPersonController::class)->name('expenses.accommodation');
                    Route::get('{person:id}/expenses/living', Expenses\GetLivingExpensesForPersonController::class)->name('expenses.living');
                    Route::patch('{person:id}/expenses/living', Expenses\UpdateLivingExpenseForPersonController::class)->name('expenses.living.update');
                    Route::delete('{person:id}/id-information/delete', People\DeletePersonIdInformationController::class)->name('id-information.delete');
                    Route::get('{person:id}/applicable-individuals', People\GetApplicableIndividualsController::class)->name('applicable-individuals');
                });

                Route::prefix('preferences-and-priorities')->name('preferences-and-priorities.')->group(function () {
                    Route::get('/', PreferencesAndPriorities\GetPreferencesAndPrioritiesController::class)->name('index');
                    Route::patch('/', PreferencesAndPriorities\UpdatePreferencesAndPrioritiesController::class)->name('update');
                });

                Route::prefix('references')->name('references.')->group(function () {
                    Route::get('/', References\GetReferencesController::class)->name('index');
                    Route::post('/', References\CreateReferenceController::class)->name('store');
                    Route::get('{reference:id}', References\GetReferenceController::class)->name('show');
                    Route::patch('{reference:id}', References\UpdateReferenceController::class)->name('update');
                    Route::delete('{reference:id}', References\DeleteReferenceController::class)->name('destroy');
                });

                Route::prefix('role-tree')->name('role-tree.')->group(function () {
                    Route::get('/', RoleTree\GetRoleTreeController::class)->name('index');
                    Route::patch('/', RoleTree\UpdateRoleTreeController::class)->name('update');

                    Route::get('/businesses', RoleTree\GetBusinessesController::class)->name('businesses');
                    Route::get('/businesses/attached', RoleTree\GetAttachedBusinessesController::class)->name('businesses.attached');
                    Route::get('/people', RoleTree\GetPeopleController::class)->name('people');
                    Route::get('/people/attached', RoleTree\GetAttachedPeopleController::class)->name('people.attached');

                    Route::post('/spv', RoleTree\AddSpvToRoleTreeController::class)->name('spvs.store');
                    Route::patch('/spv/{part:id}', RoleTree\UpdateSpvController::class)->name('spvs.update');
                    Route::post('/individual-spv', RoleTree\AddIndividualEntityToRoleTreeController::class)->name('individual-spv.store');

                    Route::prefix('guarantor')->name('guarantor.')->group(function () {
                        Route::get('/', RoleTree\GetGuarantorRoleTreeController::class)->name('index');
                        Route::patch('/{part:id}', RoleTree\UpdateGuarantorController::class)->name('update');
                        Route::post('/business', RoleTree\AddGuarantorToRoleTreeController::class)->name('business.store');
                        Route::post('/individual', RoleTree\AddIndividualGuarantorToRoleTreeController::class)->name('individual.store');
                    });

                    Route::prefix('orphans')->name('orphans.')->group(function () {
                        Route::get('/', RoleTree\GetOrphansController::class)->name('index');
                        Route::delete('/{id}', RoleTree\DeleteOrphanController::class)->name('destroy');
                    });

                    Route::get('{part:id}', RoleTree\GetNodeController::class)->name('show');
                    Route::post('{part:id}/add-person', RoleTree\AddPersonToRoleTreeController::class)->name('nodes.store-person');
                    Route::post('{part:id}/add-business', RoleTree\AddBusinessToRoleTreeController::class)->name('nodes.store-business');
                    Route::delete('{part:id}', RoleTree\RemoveNodeFromRoleTreeController::class)->name('nodes.destroy');
                });

                Route::prefix('entity-structure')->name('entity-structure.')->group(function () {
                    Route::post('add-person-applicant', EntityStructure\AddPersonApplicantToEntityStructureController::class)->name('add-person-applicant');
                    Route::post('add-person-spv', EntityStructure\AddPersonSpvToEntityStructureController::class)->name('add-person-spv');
                    Route::post('add-person-guarantor', EntityStructure\AddPersonGuarantorToEntityStructureController::class)->name('add-person-guarantor');
                    Route::post('add-business-applicant', EntityStructure\AddBusinessApplicantToEntityStructureController::class)->name('add-business-applicant');
                    Route::post('add-business-spv', EntityStructure\AddBusinessSpvToEntityStructureController::class)->name('add-business-spv');
                    Route::post('add-business-guarantor', EntityStructure\AddBusinessGuarantorController::class)->name('add-business-guarantor');

                    Route::post('{part:id}/add-person', EntityStructure\AddPersonToEntityStructureController::class)->name('nodes.add-person');
                    Route::post('{part:id}/add-business', EntityStructure\AddBusinessToEntityStructureController::class)->name('nodes.add-business');
                });
            });

            Route::prefix('{application:guid}/enablement')->name('enablement.')->group(function () {
                Route::get('application-details', Enablement\GetApplicationDetailsController::class)->name('application-details');
                Route::get('application-type', Enablement\GetApplicationTypeController::class)->name('application-type');
                Route::get('privacy-recipients', Enablement\GetRecipientsController::class)->name('privacy-recipients');
                Route::get('privacy-credit-guide/{person:id}/validate', Enablement\ValidatePrivacyAndCreditGuideController::class)->name('privacy-credit-guide.validate');

                Route::prefix('broker-acknowledgement/recipients')->name('broker-acknowledgement.recipients.')->group(function () {
                    Route::get('/', Enablement\GetRecipientsController::class)->name('index');
                    Route::post('{person:id}/generate', Enablement\GenerateBrokerAcknowledgementController::class)->name('generate');
                });

                Route::prefix('client-portal')->name('client-portal.')->group(function () {
                    Route::patch('toggle-fact-find-access', Enablement\ToggleFactFindAccessController::class)->name('toggle-fact-find-access');
                    Route::get('people', ClientPortal\GetClientPortalPeopleController::class)->name('people');
                    Route::get('configuration/{person:id}', ClientPortal\GetClientPortalConfigurationController::class)->name('configuration');
                    Route::patch('configuration/update', ClientPortal\UpdateClientPortalConfigurationController::class)->name('configuration.update');
                    Route::post('send-invite', ClientPortal\SendClientPortalInviteController::class)->name('send-invite');
                    Route::post('revoke', ClientPortal\RevokeApplicationAccessController::class)->name('revoke');
                });

                Route::patch('change-application-type', Enablement\ChangeApplicationTypeController::class)->name('change-application-type');
                Route::patch('change-stage-and-status', Enablement\ChangeStageAndStatusController::class)->name('change-stage-and-status');
                Route::patch('change-application-owner', Enablement\ChangeApplicationOwnerController::class)->name('change-application-owner');
                Route::patch('toggle-application-locked', Enablement\ToggleApplicationLockedController::class)->name('toggle-application-locked');
                Route::get('individual-details', Enablement\IndividualDetailsController::class)->name('individual-details');
                Route::get('loan-details', Enablement\GetLoanDetailsController::class)->name('loan-details');
                Route::patch('loan-details', Enablement\UpdateLoanDetailsController::class)->name('loan-details.update');
                Route::post('loan-details/calculate', Enablement\CalculateLoanDetailsController::class)->name('loan-details.calculate');
                Route::get('servicing-details', Enablement\GetServicingDetailsController::class)->name('servicing-details');
                Route::get('print-business-application', Enablement\GetPrintBusinessApplicationController::class)->name('print-business-application.show');
                Route::post('print-business-application', Enablement\PrintBusinessApplicationController::class)->name('print-business-application.store');
                Route::post('print-individual-application', Enablement\PrintIndividualApplicationController::class)->name('print-individual-application.store');
                Route::post('print', Enablement\PrintApplicationController::class)->name('print');
                Route::post('submit-to-lender', Enablement\SubmitToLenderController::class)->name('submit-to-lender');
                Route::post('submit-copilot', Enablement\SubmitCoPilotController::class)->name('submit-copilot');

                Route::get('submit-api-status', Enablement\GetSubmitApiStatusController::class)->name('submit-api-status');
                Route::get('submission-acknowledgements', Enablement\GetSubmissionAcknowledgementsController::class)->name('submission-acknowledgements.index');
                Route::post('submission-acknowledgements', Enablement\CreateSubmissionAcknowledgementsController::class)->name('submission-acknowledgements.store');

                Route::post('/send-privacy-policy/{person:id}', Enablement\SendPrivacyPolicyController::class)->name('send-privacy-policy');
                Route::get('files', Enablement\ApplicationFilesController::class)->name('files');
                Route::get('payout-details', Enablement\GetPayoutDetailsController::class)->name('payout-details');
                Route::patch('payout-details', Enablement\UpdatePayoutDetailsController::class)->name('payout-details.update');
                Route::get('lender-submission-notes', Enablement\GetLenderSubmissionNotesController::class)->name('lender-submission-notes');
                Route::patch('lender-submission-notes', Enablement\UpdateLenderSubmissionNotesController::class)->name('lender-submission-notes.update');

                Route::prefix('cpdd')->name('cpdd.')->group(function () {
                    Route::get('/', Enablement\Cpdd\GetCpddDetailsController::class)->name('index');
                    Route::patch('/', Enablement\Cpdd\UpdateCpddDetailsController::class)->name('update');
                    Route::post('/generate-pdf', Enablement\Cpdd\GenerateCpddController::class)->name('generate-pdf');
                });

                Route::prefix('bid')->name('bid.')->group(function () {
                    Route::get('/', Enablement\Bid\GetBidDetailsController::class)->name('index');
                    Route::patch('/', Enablement\Bid\UpdateBidDetailsController::class)->name('update');
                    Route::get('/secondary-lender', Enablement\Bid\GetSecondaryLenderController::class)->name('secondary-lender.index');
                    Route::patch('/secondary-lender', Enablement\Bid\UpdateSecondaryLenderController::class)->name('secondary-lender.update');
                    Route::post('/send', Enablement\Bid\SendBidController::class)->name('send');
                    Route::post('/resend', Enablement\Bid\ResendBidController::class)->name('resend');
                });

                Route::prefix('business-entities')->name('business-entities.')->group(function () {
                    Route::get('/', Enablement\BusinessEntities\GetRoleTreeController::class)->name('index');
                    Route::get('/person/{person:id}', Enablement\BusinessEntities\GetIndividualPersonController::class)->name('person');
                    Route::get('/business/{business:id}', Enablement\BusinessEntities\GetIndividualBusinessController::class)->name('business');
                });

                Route::prefix('securities')->name('securities.')->group(function () {
                    Route::get('/', Enablement\GetSecuritiesController::class)->name('index');
                    Route::post('/', Enablement\CreateSecurityController::class)->name('store');
                    Route::get('{purchase:id}', Enablement\GetSecurityController::class)->name('show');
                    Route::patch('{purchase:id}', Enablement\UpdateSecurityController::class)->name('update');
                    Route::delete('{purchase:id}', Enablement\DeleteSecurityController::class)->name('destroy');
                });

                Route::prefix('policies')->name('policies.')->group(function () {
                    Route::post('/', Enablement\CreatePolicyController::class)->name('store');
                    Route::get('{policy:id}', Enablement\GetPolicyController::class)->name('show');
                    Route::patch('{policy:id}', Enablement\UpdatePolicyController::class)->name('update');
                    Route::delete('{policy:id}', Enablement\DeletePolicyController::class)->name('destroy');
                });

                Route::prefix('quotes')->name('quotes.')->group(function () {
                    Route::get('/', EnablementQuotes\GetApplicationQuotesController::class)->name('index');
                    Route::post('/', EnablementQuotes\CreateApplicationQuoteController::class)->name('store');
                    Route::get('{applicationQuote:id}', EnablementQuotes\GetApplicationQuoteController::class)->name('show');
                    Route::delete('{applicationQuote:id}', EnablementQuotes\DeleteApplicationQuoteController::class)->name('destroy');
                    Route::post('{applicationQuote:id}/loan-details', EnablementQuotes\SaveLoanDetailsController::class)->name('loan-details.store');
                    Route::post('{applicationQuote:id}/bid-preference', EnablementQuotes\SaveBidPreferenceController::class)->name('bid-preference.store');
                    Route::post('{applicationQuote:id}/bid-secondary-preference', EnablementQuotes\SaveBidSecondaryPreferenceController::class)->name('bid-secondary-preference.store');
                    Route::post('{applicationQuote:id}/cpdd-preference', EnablementQuotes\SaveCpddPreferenceController::class)->name('cpdd-preference.store');
                });

                Route::prefix('lender-submissions')->name('lender-submissions.')->group(function () {
                    Route::get('/', Enablement\GetLenderSubmissionsController::class)->name('index');
                    Route::get('{lenderSubmission:id}', Enablement\GetLenderSubmissionController::class)->name('show');
                });

                Route::prefix('bank-statements')->name('bank-statements.')->group(function () {
                    Route::get('/', BankStatements\GetBankStatementRequestsController::class)->name('index');
                    Route::get('/insights', BankStatements\GetBankStatementInsightsController::class)->name('insights');
                    Route::post('/', BankStatements\SendBankStatementRequestController::class)->name('send');

                    Route::prefix('living')->name('living.')->group(function () {
                        Route::get('/mapped', BankStatements\GetMappedLivingExpensesController::class)->name('mapped');
                        Route::post('/auto-apply', BankStatements\AutoApplyMappedLivingExpensesController::class)->name('auto-apply');
                    });

                    Route::patch('/{bankStatementRequest}', BankStatements\UpdateBankStatementRequestController::class)->name('update');
                    Route::post('/{bankStatementRequest}/revoke', BankStatements\RevokeBankStatementRequestController::class)->name('revoke');
                });

                Route::prefix('document-collection')->name('document-collection.')->group(function () {
                    Route::get('/', DocumentCollection\GetDocumentCollectionRequestsController::class)->name('index');
                    Route::post('/', DocumentCollection\CreateDocumentCollectionRequestsController::class)->name('store');
                    Route::patch('/{documentCollectionRequest}', DocumentCollection\UpdateDocumentCollectionRequestsController::class)->name('update');
                    Route::post('/{documentCollectionRequest}/revoke', DocumentCollection\RevokeDocumentCollectionRequestsController::class)->name('revoke');
                });

                Route::prefix('direct-integrations')->name('direct-integrations.')->group(function () {
                    Route::get('current', DirectIntegrations\GetCurrentDirectIntegrationController::class)
                        ->middleware([ResolveCurrentDirectIntegration::class, ResolveLenderSpecifics::class])
                        ->name('current');

                    Route::get('supported', DirectIntegrations\GetSupportedDirectIntegrationsController::class)
                        ->name('supported');

                    Route::get('validation', DirectIntegrations\GetValidationController::class)
                        ->middleware(ResolveCurrentDirectIntegration::class)
                        ->name('validation');

                    Route::post('compliance-status', DirectIntegrations\UpdateComplianceStatusController::class)
                        ->name('compliance-status.update');

                    Route::get('lender-specific-data', DirectIntegrations\GetLenderSpecificDataController::class)
                        ->middleware([ResolveCurrentDirectIntegration::class, ResolveLenderSpecifics::class.':required'])
                        ->name('lender-specific-data');

                    Route::post('lender-specific-data', DirectIntegrations\UpdateLenderSpecificDataController::class)
                        ->middleware([ResolveCurrentDirectIntegration::class, ResolveLenderSpecifics::class.':required'])
                        ->name('lender-specific-data.update');
                });
            });
        });
    });

    Route::middleware(RequireCrmAccess::class)->prefix('individuals')->name('individuals.')->group(function () {
        Route::middleware(AuthorizeCrmEntity::class.':'.Individual::class)->group(function () {
            Route::get('/', Individuals\GetIndividualsController::class)->name('index');
            Route::get('duplicates', Individuals\GetDuplicatesController::class)->name('duplicates');
            Route::get('marketing/tags', Individuals\GetAvailableMarketingTagsController::class)->name('marketing.tags');

            Route::post('/', Individuals\CreateIndividualController::class)->name('store');

            Route::prefix('bulk')->name('bulk.')->group(function () {
                Route::post('archive', Individuals\BulkArchiveIndividualsController::class)->name('archive');
                Route::post('edit', Individuals\BulkEditIndividualsController::class)->name('edit');
            });

            Route::prefix('{individual}')->group(function () {
                Route::get('/', Individuals\GetIndividualController::class)->name('show');
                Route::patch('/', Individuals\UpdateIndividualController::class)->name('update');
                Route::get('home', Individuals\GetHomeController::class)->name('home');
                Route::get('applications', Individuals\GetIndividualApplicationsController::class)->name('applications');
                Route::get('related-applications', Individuals\GetIndividualRelatedApplicationsController::class)->name('related-applications');

                Route::post('archive', Individuals\ArchiveIndividualController::class)->name('archive');
                Route::post('unarchive', Individuals\UnarchiveIndividualController::class)->name('unarchive');
                Route::post('change-owner', Individuals\ChangeOwnerController::class)->name('change-owner');
                Route::get('documents', Individuals\GetDocumentsController::class)->name('documents');
                Route::get('introducers', Individuals\GetIntroducersController::class)->name('introducers');
                Route::post('introducers', Individuals\AddIntroducerToIndividualController::class)->name('introducers.store');
                Route::patch('introducers/{introducerUser}', Individuals\UpdateIndividualIntroducerController::class)
                    ->name('introducers.update')
                    ->scopeBindings();
                Route::post('introducers/{introducerUser}/create-account', Individuals\CreateIndividualIntroducerAccountController::class)
                    ->name('introducers.create-account')
                    ->scopeBindings();
                Route::post('introducers/{introducerUser}/resend-invite', Individuals\ResendIndividualIntroducerInviteController::class)
                    ->name('introducers.resend-invite')
                    ->scopeBindings();
                Route::post('introducers/{introducerUser}/disable-account', Individuals\DisableIndividualIntroducerAccountController::class)
                    ->name('introducers.disable-account')
                    ->scopeBindings();
                Route::post('introducers/{introducerUser}/disable-introducer', Individuals\DisableIndividualIntroducerController::class)
                    ->name('introducers.disable-introducer')
                    ->scopeBindings();
                Route::post('introducers/{introducerUser}/enable-account', Individuals\EnableIndividualIntroducerAccountController::class)
                    ->name('introducers.enable-account')
                    ->scopeBindings();
                Route::get('introducers/{introducerUser}/applications', Individuals\GetIntroducerApplicationsController::class)
                    ->name('introducers.applications')
                    ->scopeBindings();
                Route::get('introducers/applicable-organisations', Individuals\GetIntroducerApplicableOrganisationsController::class)
                    ->name('introducers.applicable-organisations');

                Route::get('relationships', Individuals\GetRelationshipsController::class)->name('relationships');
                Route::get('relationships/applicable-relationships', Individuals\GetApplicableRelationshipsController::class)->name('relationships.applicable-relationships');
                Route::post('relationships/add-individual', Individuals\AddIndividualRelationshipController::class)->name('relationships.add-individual');
                Route::post('relationships/add-organisation', Individuals\AddOrganisationRelationshipController::class)->name('relationships.add-organisation');
                Route::post('relationships/remove-relationship', Individuals\RemoveRelationshipController::class)->name('relationships.remove-relationship');

                Route::prefix('marketing')->name('marketing.')->group(function () {
                    Route::get('/', Individuals\GetMarketingController::class)->name('show');
                    Route::post('toggle-consent', Individuals\ToggleMarketingConsentController::class)->name('toggle-consent');
                    Route::post('toggle-staying-in-touch', Individuals\ToggleStayingInTouchController::class)->name('toggle-staying-in-touch');

                    Route::prefix('tags')->name('tags.')->group(function () {
                        Route::get('/', Individuals\GetAvailableMarketingTagsController::class)->name('index');
                        Route::post('/', Individuals\AttachMarketingTagController::class)->name('store');
                        Route::delete('{marketingTag}', Individuals\DetachMarketingTagController::class)->name('destroy');
                    });
                });

                Route::get('notes', Individuals\GetNotesController::class)->name('notes.index');
                Route::post('notes', Individuals\CreateNoteController::class)->name('notes.store');
                Route::get('notes/{note:id}', Individuals\GetNoteController::class)->name('notes.show');
                Route::patch('notes/{note:id}', Individuals\UpdateNoteController::class)->name('notes.update');
                Route::delete('notes/{note:id}', Individuals\DeleteNoteController::class)->name('notes.destroy');

                Route::prefix('sms')->name('sms.')->group(function () {
                    Route::get('/', Sms\Individual\GetIndividualSmsMessagesController::class)->name('index');
                    Route::get('/available-recipients', Sms\Individual\GetIndividualAvailableRecipientsController::class)->name('available-recipients');
                    Route::get('/templates', Sms\Individual\GetIndividualTemplatesController::class)->name('templates');
                    Route::post('/send', Sms\Individual\SendIndividualSmsMessageController::class)->name('send');
                });
            });
        });
    });

    Route::middleware(RequireCrmAccess::class)->prefix('organisations')->name('organisations.')->group(function () {
        Route::middleware(AuthorizeCrmEntity::class.':'.Organisation::class)->group(function () {
            Route::get('/', Organisations\GetOrganisationsController::class)->name('index');
            Route::get('duplicates', Organisations\GetDuplicatesController::class)->name('duplicates');

            Route::post('/', Organisations\CreateOrganisationController::class)->name('store');

            Route::prefix('bulk')->name('bulk.')->group(function () {
                Route::post('archive', Organisations\BulkArchiveOrganisationsController::class)->name('archive');
                Route::post('edit', Organisations\BulkEditOrganisationsController::class)->name('edit');
            });

            Route::get('{organisation}', Organisations\GetOrganisationController::class)->name('show');
            Route::patch('{organisation}', Organisations\UpdateOrganisationController::class)->name('update');
            Route::post('{organisation}/archive', Organisations\ArchiveOrganisationController::class)->name('archive');
            Route::post('{organisation}/unarchive', Organisations\UnarchiveOrganisationController::class)->name('unarchive');
            Route::post('{organisation}/change-owner', Organisations\ChangeOwnerController::class)->name('change-owner');

            Route::get('{organisation}/home', Organisations\GetHomeController::class)->name('home');
            Route::get('{organisation}/home/applicable-key-contacts', Organisations\GetApplicableKeyContactsController::class)->name('home.applicable-key-contacts');
            Route::post('{organisation}/home/add-key-contact', Organisations\AddKeyContactController::class)->name('home.add-key-contact');
            Route::post('{organisation}/home/remove-key-contact', Organisations\RemoveKeyContactController::class)->name('home.remove-key-contact');
            Route::post('{organisation}/home/make-key-contact-primary', Organisations\MakeKeyContactPrimaryController::class)->name('home.make-key-contact-primary');
            Route::get('{organisation}/applications', Organisations\GetOrganisationApplicationsController::class)->name('applications');
            Route::get('{organisation}/related-applications', Organisations\GetOrganisationRelatedApplicationsController::class)->name('related-applications');

            Route::get('{organisation}/entity-structure', Organisations\GetEntityStructureController::class)->name('entity-structure');
            Route::get('{organisation}/entity-structure/applicable-organisations', Organisations\GetApplicableOrganisationsController::class)->name('entity-structure.applicable-organisations');
            Route::get('{organisation}/entity-structure/applicable-individuals', Organisations\GetApplicableIndividualsController::class)->name('entity-structure.applicable-individuals');
            Route::post('{organisation}/entity-structure/remove-relationship', Organisations\RemoveEntityStructureRelationshipController::class)->name('entity-structure.remove-relationship');
            Route::post('{organisation}/entity-structure/add-relationship', Organisations\AddEntityStructureRelationshipController::class)->name('entity-structure.add-relationship');
            Route::get('{organisation}/relationships', Organisations\GetRelationshipsController::class)->name('relationships');
            Route::get('{organisation}/relationships/applicable-relationships', Organisations\GetApplicableRelationshipsController::class)->name('relationships.applicable-relationships');
            Route::post('{organisation}/relationships/add-individual', Organisations\AddIndividualRelationshipController::class)->name('relationships.add-individual');
            Route::post('{organisation}/relationships/add-organisation', Organisations\AddOrganisationRelationshipController::class)->name('relationships.add-organisation');
            Route::post('{organisation}/relationships/remove-relationship', Organisations\RemoveRelationshipController::class)->name('relationships.remove-relationship');
            Route::get('{organisation}/documents', Organisations\GetDocumentsController::class)->name('documents');
            Route::get('{organisation}/introducers', Organisations\GetIntroducersController::class)->name('introducers');
            Route::get('{organisation}/introducers/applicable-individuals', Organisations\GetIntroducerApplicableIndividualsController::class)->name('introducers.applicable-individuals');
            Route::get('{organisation}/introducers/applications', Organisations\GetIntroducerApplicationsController::class)
                ->name('introducers.applications');

            Route::get('{organisation}/notes', Organisations\GetNotesController::class)->name('notes.index');
            Route::post('{organisation}/notes', Organisations\CreateNoteController::class)->name('notes.store');
            Route::get('{organisation}/notes/{note:id}', Organisations\GetNoteController::class)->name('notes.show');
            Route::patch('{organisation}/notes/{note:id}', Organisations\UpdateNoteController::class)->name('notes.update');
            Route::delete('{organisation}/notes/{note:id}', Organisations\DeleteNoteController::class)->name('notes.destroy');
        });
    });

    Route::middleware(RequireCrmAccess::class)->prefix('groups')->name('groups.')->group(function () {
        Route::middleware(AuthorizeCrmEntity::class.':'.Collection::class)->group(function () {
            Route::get('/', Collections\GetCollectionsController::class)->name('index');
            Route::post('/', Collections\CreateCollectionController::class)->name('store');

            Route::prefix('{collection}')->group(function () {
                Route::get('/', Collections\GetCollectionController::class)->name('show');
                Route::post('archive', Collections\ArchiveCollectionController::class)->name('archive');
                Route::post('unarchive', Collections\UnarchiveCollectionController::class)->name('unarchive');
                Route::post('change-owner', Collections\ChangeOwnerController::class)->name('change-owner');

                Route::prefix('members')->name('members.')->group(function () {
                    Route::get('/', Collections\GetCollectionMembersController::class)->name('index');
                    Route::get('search', Collections\SearchIndividualsController::class)->name('search')
                        ->middleware(AuthorizeCrmEntity::class.':'.Individual::class);
                    Route::post('/', Collections\AddCollectionMembersController::class)->name('store');
                    Route::delete('{individual}', Collections\RemoveCollectionMemberController::class)->name('destroy');
                });
            });
        });
    });

    Route::middleware(RequireCrmAccess::class)->prefix('deals')->name('deals.')->group(function () {
        Route::post('/', Deals\CreateDealController::class)->name('store');

        Route::get('introducer-groups', Deals\GetIntroducerGroupsController::class)
            ->name('introducer-groups');
        Route::get('introducer-users', Deals\GetIntroducerUsersController::class)
            ->name('introducer-users');

        Route::prefix('{application:guid}')->group(function () {
            Route::get('enquiry-summary', Deals\GetEnquirySummaryController::class)->name('enquiry-summary');
            Route::patch('enquiry-summary', Deals\UpdateEnquirySummaryController::class)->name('enquiry-summary.update');

            Route::get('opportunity-summary', Deals\GetOpportunitySummaryController::class)->name('opportunity-summary');
            Route::patch('opportunity-summary', Deals\UpdateOpportunitySummaryController::class)->name('opportunity-summary.update');

            Route::get('deal-summary', Deals\GetDealSummaryController::class)->name('deal-summary');

            Route::patch('introducer', Deals\UpdateDealIntroducerController::class)->name('introducer.update');

            Route::prefix('contact-attempts')->name('contact-attempts.')->group(function () {
                Route::post('increment', Deals\IncrementContactAttemptsController::class)->name('increment');
                Route::post('decrement', Deals\DecrementContactAttemptsController::class)->name('decrement');
            });

            Route::prefix('related-contacts')->name('related-contacts.')->group(function () {
                Route::get('search/individuals', Deals\SearchIndividualsController::class)->name('search.individuals')
                    ->middleware(AuthorizeCrmEntity::class.':'.Individual::class);

                Route::get('search/organisations', Deals\SearchOrganisationsController::class)->name('search.organisations')
                    ->middleware(AuthorizeCrmEntity::class.':'.Organisation::class);

                Route::post('/', Deals\CreateRelatedContactController::class)->name('store');
                Route::patch('{relatedContact}', Deals\UpdateRelatedContactController::class)->name('update')
                    ->can('update', 'relatedContact');
                Route::delete('{relatedContact}', Deals\RemoveRelatedContactController::class)->name('destroy')
                    ->can('delete', 'relatedContact');
            });
        });
    });

    // Notes is now available to standalone and newcrm users
    Route::middleware(AuthorizeApplicationForms::class)->prefix('deals')->name('deals.')->group(function () {
        Route::prefix('{application:guid}')->group(function () {
            Route::get('notes', Deals\GetNotesController::class)->name('notes.index');
            Route::post('notes', Deals\CreateNoteController::class)->name('notes.store');
            Route::get('notes/{brokerNote:id}', Deals\GetNoteController::class)->name('notes.show');
            Route::patch('notes/{brokerNote:id}', Deals\UpdateNoteController::class)->name('notes.update');
            Route::delete('notes/{brokerNote:id}', Deals\DeleteNoteController::class)->name('notes.destroy');
        });
    });

    Route::middleware(RequireCrmAccess::class)->prefix('crm-dashboard')->name('crm-dashboard.')->group(function () {
        Route::prefix('business')->name('business.')->group(function () {
            Route::get('active-deals', Dashboard\GetActiveDealsController::class)->name('active-deals');
            Route::get('conversion-rates', Dashboard\GetConversionRatesController::class)->name('conversion-rates');
            Route::get('deal-overview', Dashboard\GetDealOverviewController::class)->name('deal-overview');
            Route::get('financial-year', Dashboard\GetFinancialYearReportController::class)->name('financial-year');

            Route::prefix('pipeline')->name('pipeline.')->group(function () {
                Route::get('settlements', Dashboard\GetPipelineSettlementAggregatesController::class)->name('settlements');
                Route::get('settlements/expanded', Dashboard\GetPipelineSettlementsExpandedController::class)->name('settlements.expanded');

                Route::get('not-settled', Dashboard\GetPipelineNotSettledAggregatesController::class)->name('not-settled');
                Route::get('not-settled/expanded', Dashboard\GetPipelineNotSettledExpandedController::class)->name('not-settled.expanded');
            });
        });

        Route::prefix('broker')->name('broker.')->group(function () {
            Route::prefix('pipeline')->name('pipeline.')->group(function () {
                Route::get('settlements', Dashboard\GetPipelineSettlementsController::class)->name('settlements');
                Route::get('not-settled', Dashboard\GetPipelineNotSettledController::class)->name('not-settled');
            });
        });

        Route::prefix('introducer')->name('introducer.')->group(function () {
            Route::prefix('pipeline')->name('pipeline.')->group(function () {
                Route::get('settlements', Dashboard\GetPipelineSettlementIntroducerAggregatesController::class)->name('settlements');
                Route::get('settlements/expanded', Dashboard\GetPipelineSettlementIntroducerExpandedController::class)->name('settlements.expanded');

                Route::get('not-settled', Dashboard\GetPipelineNotSettledIntroducerAggregatesController::class)->name('not-settled');
                Route::get('not-settled/expanded', Dashboard\GetPipelineNotSettledIntroducerExpandedController::class)->name('not-settled.expanded');
            });
        });
    });

    Route::prefix('calculators')->name('calculators.')->group(function () {
        Route::post('ytd-wage', CalculateYearToDateWageController::class)
            ->name('ytd-wage');
        Route::post('business-activity-statement', CalculateBasController::class)
            ->name('business-activity-statement');
        Route::post('business-activity-statement/download', DownloadBasController::class)
            ->name('business-activity-statement.download');
        Route::post('statement-of-position', CalculateStatementOfPositionController::class)
            ->name('statement-of-position');
        Route::post('statement-of-position/download', DownloadStatementOfPositionController::class)
            ->name('statement-of-position.download');
        Route::post('property-development-funding-worksheet', CalculatePropertyDevelopmentFundingWorksheetController::class)
            ->name('property-development-funding-worksheet');
        Route::post('property-development-funding-worksheet/download', DownloadPropertyDevelopmentFundingWorksheetController::class)
            ->name('property-development-funding-worksheet.download');
        Route::post('financial-scorecard', FinancialScorecards\CalculateFinancialScorecardController::class)
            ->name('financial-scorecard');
        Route::post('financial-scorecard/annualise', FinancialScorecards\AnnualiseFinancialPeriodController::class)
            ->name('annualise-financial-period');
        Route::post('weighted-average-lease-expiry', CalculateWaleController::class)
            ->name('weighted-average-lease-expiry');
        Route::post('weighted-average-lease-expiry/download', DownloadWaleController::class)
            ->name('weighted-average-lease-expiry.download');
        Route::post('structured-payments', CalculateStructuredPaymentsController::class)
            ->name('structured-payments');
        Route::post('structured-payment-periods', GetStructuredPaymentPeriodsController::class)
            ->name('structured-payment-periods');

        Route::prefix('{application:guid}/structured-payments')->middleware(AuthorizeApplicationForms::class)->name('structured-payments.')->group(function () {
            Route::get('for-loan/download-csv', DownloadStructuredPaymentsCsvController::class)->name('loan.download-csv');
            Route::get('for-loan/download-pdf', DownloadStructuredPaymentsPdfController::class)->name('loan.download-pdf');
            Route::get('for-loan', GetStructuredPaymentsController::class)->name('loan.show');
            Route::put('for-loan', CreateOrUpdateStructuredPaymentsController::class)->name('loan.create-or-update');

            Route::get('{calculator:id}/download-csv', DownloadStructuredPaymentsCsvController::class)->name('calculator.download-csv');
            Route::get('{calculator:id}/download-pdf', DownloadStructuredPaymentsPdfController::class)->name('calculator.download-pdf');
            Route::get('{calculator:id}', GetStructuredPaymentsController::class)->name('calculator.show');
            Route::put('{calculator:id}', CreateOrUpdateStructuredPaymentsController::class)->name('calculator.create-or-update');
        });
    });

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', ListDocumentsController::class)->name('index');

        Route::get('tax-invoice-request/customer', GetCustomerController::class)
            ->name('tax-invoice-request.customer');

        Route::get('brokerage-and-origination-invoice/suggested-target', SuggestedTargetController::class)
            ->name('brokerage-and-origination-invoice.suggested-target');

        Route::get('brokerage-and-origination-invoice/download', BrokerageAndOriginationFeeInvoice\DownloadDocumentController::class)
            ->name('brokerage-and-origination-invoice.download');
    });

    Route::prefix('equifax')->name('equifax-reports.')->group(function () {
        Route::get('products', GetEquifaxProductController::class)->name('products.index');
        Route::patch('/group/enable', EnableGroupEquifaxReportingController::class)->name('group.enable');

        Route::middleware(AuthoriseEquifax::class)->group(function () {
            Route::get('/', ListEquifaxReportsController::class)->name('index');
            Route::get('/download-reports', DownloadReportsCsvController::class)->name('download-reports');
            Route::get('/organisations', GetOrganisationsController::class)->name('organisations.index');
            Route::get('/summary', SummaryEquifaxReportsController::class)->name('summary');
            Route::get('/{equifax}', GetEquifaxReportController::class)->name('show');
            Route::post('score-seeker', ScoreSeekerController::class)->name('score-seeker')->middleware(EnsureFeaturesAreActive::using(InternalUser::class));
            Route::post('apply', EquifaxApplyController::class)->name('apply');
            Route::post('ppsr', PpsrController::class)->name('ppsr');
            Route::post('beneficial-owner', BeneficialOwnerController::class)->name('beneficial-owner');
            Route::post('company-file-current', CompanyFileCurrentController::class)->name('company-file-current');
        });

        Route::prefix('{application:guid}/reports')->middleware([
            AuthorizeApplicationForms::class,
            AuthoriseEquifax::class,
        ])->name('reports.')->group(function () {
            Route::get('/', GetApplicationEquifaxReportsController::class)->name('index');

            Route::post('/ppsr', SubmitApplicationPpsrController::class)->name('ppsr.create');
            Route::get('/ppsr/{equifaxReport}', GetApplicationPpsrReportController::class)->name('ppsr.show');

            Route::post('/apply', SubmitApplicationApplyController::class)->name('apply.create');
            Route::get('/apply/{equifaxReport}', GetApplicationApplyReportController::class)->name('apply.show');

            Route::post('/business', SubmitApplicationBusinessReportController::class)->name('business.create');
            Route::get('/business/{equifaxReport}', GetApplicationBusinessReportController::class)->name('business.show');
        });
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

    Route::prefix('autograb')->name('autograb.')->group(function () {
        Route::get('/facets', GetFacetsController::class)->name('facets');
        Route::get('/search', SearchVehiclesController::class)->name('search');
        Route::get('/vehicles/vins/{vin}', GetVehicleByVinController::class)->name('vin');
        Route::get('/vehicles/regos/{rego}', GetVehicleByRegoController::class)->name('rego');
        Route::get('/vehicles/{vehicleId}/photos', GetVehiclePhotosController::class)->name('vehicle.photos');
        Route::get('/vehicles/{vehicleId}', GetVehicleController::class)->name('vehicle');
        Route::post('/valuations/predict', PredictValuationController::class)->name('valuation');
    });

    Route::prefix('kyc')->name('kyc.')->group(function () {
        Route::post('/search', KycSearchController::class)->name('search');

        Route::get('/', [KycLookupController::class, 'index'])->name('lookups.index');
        Route::post('/', [KycLookupController::class, 'store'])->name('lookups.store');
        Route::post('/{lookup}/applications', KycApplicationController::class)->name('lookups.applications.store');
        Route::get('/{lookup}', [KycLookupController::class, 'show'])->name('lookups.show');
    });

    Route::prefix('lender-resources')->name('lender-resources.')->group(function () {
        Route::get('box-token', LenderResourceFilesController::class)->name('box-token');

        Route::middleware('feature:broker_bible')->prefix('broker-bible')->group(function () {
            Route::get('/{appendix?}/{for?}', BrokerBibleController::class)->name('run-broker-bible');
        });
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

    Route::prefix('loan-calculators')->name('loan-calculators.')->group(function () {
        Route::post('/', LoanCalculators\StoreLoanCalculatorController::class)->name('store');
        Route::get('/{calculator}', LoanCalculators\GetLoanCalculatorController::class)->name('show');
        Route::get('/{calculator}/download', DownloadAmortisationScheduleCsvController::class)->name('download');
        Route::patch('/{calculator}', LoanCalculators\UpdateLoanCalculatorController::class)->name('update');
        Route::delete('/{calculator}', LoanCalculators\DeleteLoanCalculatorController::class)->name('delete');
    });

    Route::prefix('referral-hubs')->name('referral-hubs.')->group(function () {
        Route::prefix('/owned')->name('owned.')->group(function () {
            Route::get('/', GetOwnedReferralHubController::class)->name('show');
            Route::patch('/', UpdateOwnedReferralHubController::class)->name('update');
            Route::get('/agreements', GetOwnedReferralHubAgreementsController::class)->name('agreements');
            Route::patch('/agreements/{referralHubAgreement}', UpdateOwnedReferralHubAgreementController::class)->name('agreements.update');
            Route::get('/agreements/{referralHubAgreement}', GetOwnedReferralHubAgreementController::class)->name('agreements.show');
            Route::put('/agreements/{referralHubAgreement}', TerminateOwnedReferralHubAgreementController::class)->name('agreements.terminate');
            Route::get('/available-groups', GetOwnedReferralHubGroupsController::class)->name('available-groups');
            Route::get('/available-referrers/{group}', GetOwnedGroupReferrersController::class)->name('available-referrers');
            Route::get('/available-introducers/{group}', GetPrivateIntroducersController::class)->name('available-introducers');
            Route::patch('/settings', UpdateOwnedReferralHubSettingsController::class)->name('settings.update');
            Route::post('/toggle-availability', ToggleOwnedReferralHubAvailabilityController::class)->name('toggle-availability');
            Route::get('/private-introducer-groups', GetPrivateIntroducerGroupsController::class)->name('private-introducer-groups');
        });

        Route::prefix('/{referralHub}/agreement')->name('agreement.')->group(function () {
            Route::get('/', GetReferralHubAgreementController::class)->name('show');
            Route::post('/execute', ExecuteReferralHubAgreementController::class)->name('execute');
            Route::post('/send', SendReferralHubAgreementController::class)->name('send');
        });

        Route::get('/', GetReferralHubsController::class)->name('index');
        Route::get('/{referralHub}', GetReferralHubController::class)->name('show');

        Route::get('/agreements-for-group/{group}', GetLatestAgreementForGroupController::class)->name('agreements-for-group');
    });

    Route::prefix('partner-portal')->name('partner-portal.')->group(function () {
        Route::prefix('/referrals')->name('referrals.')->group(function () {
            Route::post('/', CreateReferralController::class)->name('store');
            Route::post('/co-pilot', CreateCoPilotController::class)->name('co-pilot.store');

            Route::get('/', ListReferralsController::class)->name('index');
            Route::get('/total', GetTotalReferralsController::class)->name('total');
            Route::get('/{application:guid}', GetReferralController::class)->name('show');
            Route::get('/{application:guid}/notes', GetApplicationNotesController::class)->name('notes');
        });
    });

    Route::prefix('securities')->name('securities.')->group(function () {
        Route::get('{application:guid}', SecuritiesController::class)->name('securities');
        Route::get('{application:guid}/{security}', [SecuritiesController::class, 'edit'])->name('edit');
    });

    Route::get('/standalone-quotes', GetStandaloneQuotesController::class)->name('standalone-quotes.index');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('current-user', CurrentUser::class)->name('current-user');
        Route::get('accessible-users', AccessibleUsersController::class)->name('accessible-users');
        Route::get('accessible-groups', AccessibleGroupsController::class)->name('accessible-groups');
        Route::get('default-group', DefaultGroupUsersController::class)->name('default-group');

        Route::prefix('/password')->name('password.')->group(function () {
            Route::post('/update', [PasswordController::class, 'update'])->name('update');
        });

        Route::prefix('/two-factor')->name('two-factor.')->group(function () {
            Route::post('/reset', ResetTwoFactorAuthenticationController::class)->middleware(['password.require'])->name('reset');
        });

        Route::prefix('impersonation')->name('impersonation.')->group(function () {
            Route::get('users', GetImpersonatableUsersController::class)->name('users');
            Route::post('start/{user}', StartImpersonationController::class)->name('start');
            Route::post('stop', StopImpersonationController::class)->name('stop');
        });

        Route::get('available-owners', Crm\GetAvailableOwnersController::class)
            ->name('available-owners')
            ->middleware(RequireCrmAccess::class);
    });

    Route::prefix('account-settings')->name('account-settings.')->group(function () {
        Route::middleware(AuthoriseIntegrations::class)->prefix('integrations')->name('integrations.')->group(function () {
            Route::get('/', Integrations\GetIntegrationsController::class)->name('index');
            Route::get('{connectorType:id}', Integrations\GetIntegrationController::class)->name('show');
            Route::patch('{connectorType:id}', Integrations\SaveIntegrationController::class)->name('update');
            Route::delete('{connectorType:id}', Integrations\DeleteIntegrationController::class)->name('destroy');
        });

        Route::prefix('group')->name('group.')->group(function () {
            Route::put('/', Group\UpdateTopSixLendersController::class)->name('update');

            Route::get('theme', Group\GetThemeController::class)->name('theme.show');
            Route::post('theme', Group\UpdateThemeController::class)->name('theme.update');

            Route::prefix('logo')->name('logo.')->group(function () {
                Route::post('/', Group\UploadLogoController::class)->name('upload');

                Route::delete('/{type}', Group\DeleteImageController::class)->name('delete');
            });
        });
    });

    Route::prefix('abr/search')->name('abr.search.')->group(function () {
        Route::get('name', SearchByNameController::class)->name('name');
        Route::get('abn', SearchAbnController::class)->name('abn');
        Route::get('acn', SearchAcnController::class)->name('acn');
    });

    Route::get('/lenders', GetLendersController::class)->name('lenders');
    Route::get('/commercial-lenders', GetCommercialLendersController::class)->name('commercial-lenders');
    Route::resource('connector-types', ConnectorTypesController::class)->only('index');
    Route::resource('connectors', ConnectorsController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('servicing-calculator', CalculateServiceability::class)->name('servicing-calculator.calculate');
    Route::get('formulas', GetFormulasController::class)->name('formulas.index');
    Route::get('system-notifications', GetSystemNotificationsController::class)->name('system-notifications.index');

    Route::prefix('scratchpad/{scratchpadEntity}/{id}')
        ->name('scratchpad.')
        ->where(['scratchpadEntity' => ScratchpadEntityType::routePattern()])
        ->middleware(AuthorizeScratchpadEntity::class)
        ->group(function () {
            Route::get('/', Crm\GetScratchpadController::class)
                ->name('show');
            Route::patch('/', Crm\UpdateScratchpadController::class)
                ->name('update');
            Route::post('/convert-to-note', Crm\ConvertScratchpadToNoteController::class)
                ->name('convert-to-note');
        });

    Route::prefix('insights')->name('insights.')->group(function () {
        Route::prefix('interactions')->name('interactions.')->group(function () {
            Route::get('/', Insights\GetInteractionsController::class)->name('index');
            Route::post('/', Insights\CreateInteractionController::class)->name('store');
            Route::post('knowledge-base/chat', Insights\KnowledgeBaseChatController::class)->name('knowledge-base.chat');
            Route::get('/prompts', Insights\GetDefaultPromptsController::class)->name('prompts');

            Route::prefix('console')->name('console.')->group(function () {
                Route::get('/', Insights\Console\GetConsoleInteractionsController::class)->name('index');
                Route::post('chat', Insights\Console\InteractionConsoleChatController::class)->name('chat');
                Route::get('{interaction}', Insights\Console\GetConsoleInteractionMessageController::class)->name('show');
            });

            Route::get('/{interaction}', Insights\GetInteractionMessageController::class)->name('show');
            Route::delete('/{interaction}', Insights\DeleteInteractionController::class)->name('destroy');
            Route::patch('/{interaction}', Insights\UpdateInteractionController::class)->name('update');
            Route::prefix('message')->name('messages.')->group(function () {
                Route::post('/{interactionMessage}/feedback', Insights\CreateInteractionMessageFeedbackController::class)->name('feedback.store');
                Route::put('/{interactionMessage}/feedback', Insights\UpdateInteractionMessageFeedbackController::class)->name('feedback.update');
                Route::delete('/{interactionMessage}/feedback', Insights\DeleteInteractionMessageFeedbackController::class)->name('feedback.destroy');
            });
        });
    });
});
