<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Nodifi\Enum\Values\LoanType;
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

    actingAs($application->owner);

    getJson(route('api.v2.applications.enablement.direct-integrations.current', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->assertJson([
            'lenderSpecificForm' => LenderSpecificForm::PepperConsumer->value,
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
        ]);
});
