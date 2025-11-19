<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Lenders\Integrations\Pepper\Specifications\PepperConsumerSpecification;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can support applications', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Capital)->id,
    ]);

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeTrue();

    expect((new SupportedDirectIntegration(LenderSlug::Westpac, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::CommercialSecured))->isSupportedBy($application))
        ->toBeFalse();
});

it('can support blank applications', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();
});

it('returns specifications', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Pepper, LenderFeature::ConsumerSecured))->specification($application))
        ->toBeInstanceOf(PepperConsumerSpecification::class);
});

it('returns null when no specification is found', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegration(LenderSlug::Other, LenderFeature::ConsumerSecured))->specification($application))
        ->toBeNull();
});
