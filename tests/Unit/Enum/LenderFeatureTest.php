<?php

declare(strict_types=1);

use App\Enums\LenderFeature;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can represent a commercial lending application', function () {
    $application = Application::factory()->create([
        'type' => ApplicationType::commercialLending(),
    ]);

    expect(LenderFeature::fromApplication($application))->toBe(LenderFeature::CommercialLending);
});

it('can represent a commercial secured application', function () {
    $application = Application::factory()
        ->commercialEntity()
        ->create();

    expect(LenderFeature::fromApplication($application))->toBe(LenderFeature::CommercialSecured);
});

it('can represent a consumer secured application', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    expect(LenderFeature::fromApplication($application))->toBe(LenderFeature::ConsumerSecured);
});

it('can represent a consumer unsecured application', function () {
    $application = Application::factory()
        ->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::No->value,
        ])
        ->create();

    expect(LenderFeature::fromApplication($application))->toBe(LenderFeature::ConsumerUnsecured);
});

it('can represent a commercial unsecured application', function () {
    $application = Application::factory()
        ->withLoan([
            'loan_type' => LoanType::unsecured(),
            'finance_for_business_purposes' => YesNo::Yes->value,
        ])
        ->create();

    expect(LenderFeature::fromApplication($application))->toBe(LenderFeature::CommercialUnsecured);
});

it('fails gracefully when an application does not have enough data to resolve a feature', function () {
    $application = Application::factory()->create();

    expect(LenderFeature::fromApplication($application))->toBeNull();
});
