<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enums\Applications\ProductType;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\LoanTerm;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\Lender;
use App\Models\Application\LenderSubmission;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Support\Specifications\Services;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns the current direct integration data for a lender with lender-specific data', function () {
    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create();

    app(Services\Specification::class)
        ->fake()
        ->alwaysFail();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
        ]);
});

it('returns the current direct integration data for a lender with no lender-specific data', function () {
    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Westpac->value => [
            LenderFeature::ConsumerSecured,
        ],
        LenderSlug::Pepper->value => [
            LenderFeature::ConsumerSecured,
        ],
    ]]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysFail();

    $application = Application::factory()
        ->owned()
        ->withLoan([
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Westpac)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
        ])
        ->create();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => null,
            'validationStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
        ]);
});

it('returns valid step status for validation for a lender with lender-specific data and privacy is signed', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
        ]);
});

it('returns invalid step status for validation for a lender with lender-specific data and privacy is signed', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->owned()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysFail();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
        ]);
});

it('returns a valid status for lender submission step with a successful submission', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $owner->ownedConnectors()->save(
        Connector::factory()->active()->pepperConsumer()->make()
    );

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    $application->lenderSubmissions()->save(
        LenderSubmission::factory()->create([
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        ])
    );

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Valid->value,
            'hasCredentials' => true,
        ]);
});

it('returns invalid status for lender submission step with no successful lender submission', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $owner->ownedConnectors()->save(
        Connector::factory()->active()->pepperConsumer()->make()
    );

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
            'hasCredentials' => true,
        ]);
});

it('returns invalid status for lender submission step with no credentials', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    $application->lenderSubmissions()->save(
        LenderSubmission::factory()->create([
            'status' => LenderSubmissionStatus::lenderSubmissionSuccessful()->value,
        ])
    );

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
            'hasCredentials' => false,
        ]);
});

it('returns false when there is no existing successful submission', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
            'hasCredentials' => false,
            'hasSuccessfulSubmission' => false,
        ]);
});

it('returns true when there is existing successful submission', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->withActiveLenderSubmission(LenderSlug::Pepper)
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    app(Services\Specification::class)
        ->fake()
        ->alwaysPass();

    actingAs($application->owner);

    $primaryApplicant = $application->primaryApplicant();

    $primaryApplicant->privacyDisclosures()->save(
        PrivacyDisclosure::factory()->current()->signed()->make()
    );

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Valid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
            'hasCredentials' => false,
            'hasSuccessfulSubmission' => true,
        ]);
});

it('returns submission summary details', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $application = Application::factory()
        ->owned($owner)
        ->withLoan([
            'product_type' => ProductType::PersonalLoan,
            'actual_lender_id' => Lender::whereSlug(LenderSlug::Pepper)->first()->id,
            'finance_for_business_purposes' => YesNo::No->value,
            'loan_type' => LoanType::assetFinance(),
            'actual_broker_commission_inc_gst' => '1000000',
            'actual_required_loan_amount' => '1500000',
            'actual_term_months' => LoanTerm::TERM_24_MONTHS,
            'actual_payment_terms' => PaymentTerm::inArrears(),
            'actual_customer_rate' => 12.5,
            'actual_base_rate' => 10.5,
            'actual_broker_fee' => 200,
            'actual_bank_fees' => 100,
            'actual_balloon' => 180000,
            'balloon_percentage' => 12,
        ])
        ->create();

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderName' => Lender::whereSlug(LenderSlug::Pepper)->first()->name,
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
            'validationStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSpecificDataStatus' => DirectIntegrationStepStatus::Invalid->value,
            'lenderSubmissionStatus' => DirectIntegrationStepStatus::Invalid->value,
            'submissionSummary' => [
                'loanWriterEmail' => 'test@gmail.com',
                'applicationNumber' => '',
                'term' => '24 Months In Arrears',
                'customerRate' => 12.5,
                'baseRate' => 10.5,
                'originationFee' => [
                    'value' => '200.00',
                    'currency' => '$200.00',
                ],
                'establishmentFee' => [
                    'value' => '100.00',
                    'currency' => '$100.00',
                ],
                'brokerageIncGst' => [
                    'value' => '1000000.00',
                    'currency' => '$1,000,000.00',
                ],
                'requiredAmount' => [
                    'value' => '1500000.00',
                    'currency' => '$1,500,000.00',
                ],
                'balloon' => [
                    'method' => '$',
                    'amount' => [
                        'value' => '180000.00',
                        'currency' => '$180,000.00',
                    ],
                    'percentage' => '12',
                ],
            ],
        ]);
});

it('returns an invalid validation status when compliance has not been comleted', function () {
    $application = Application::factory()
        ->owned()
        ->commercialEntity()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::whereSlug(LenderSlug::Westpac)->first()->id,
        'finance_for_business_purposes' => YesNo::Yes->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'validationStatus' => DirectIntegrationStepStatus::Invalid->value,
        ]);
});

it('resolves the ability for the current user to edit credentials on an owned application', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $owner->ownedConnectors()->save(
        Connector::factory()->active()->pepperConsumer()->make()
    );

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'hasCredentials' => true,
            'canEditCredentials' => true,
        ]);
});

it('resolves the ability for the current user to edit credentials on an application they do not own', function () {
    $owner = User::factory()->active()->create([
        'email' => 'test@gmail.com',
    ]);

    $owner->ownedConnectors()->save(
        Connector::factory()->active()->pepperConsumer()->make()
    );

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($owner)
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Pepper)->id,
        'finance_for_business_purposes' => YesNo::No->value,
        'loan_type' => LoanType::assetFinance(),
    ]);

    actingAs(test()->resolveActor('admin'));

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'hasCredentials' => true,
            'canEditCredentials' => false,
        ]);
});
