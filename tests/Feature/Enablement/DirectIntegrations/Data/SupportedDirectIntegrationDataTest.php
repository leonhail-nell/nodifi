<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Data\SupportedDirectIntegrationData;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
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

    expect((new SupportedDirectIntegrationData(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeTrue();

    expect((new SupportedDirectIntegrationData(LenderSlug::Westpac, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();

    expect((new SupportedDirectIntegrationData(LenderSlug::Capital, LenderFeature::CommercialSecured))->isSupportedBy($application))
        ->toBeFalse();
});

it('can support blank applications', function () {
    $application = Application::factory()->create();

    expect((new SupportedDirectIntegrationData(LenderSlug::Capital, LenderFeature::ConsumerSecured))->isSupportedBy($application))
        ->toBeFalse();
});
