<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Enums\DirectIntegrationStepStatus;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\Specifications\Services;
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
