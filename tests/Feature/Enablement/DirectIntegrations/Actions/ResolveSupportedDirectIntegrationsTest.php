<?php

declare(strict_types=1);

use App\Enablement\DirectIntegrations\Actions\ResolveSupportedDirectIntegrations;
use App\Enablement\DirectIntegrations\Data\SupportedDirectIntegrationData;
use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('populates from config', function () {
    expect(app(ResolveSupportedDirectIntegrations::class)->__invoke())
        ->toContainOnlyInstancesOf(SupportedDirectIntegrationData::class);
});

it('returns a list of lenders, and the supported application types they may submit.', function () {
    config(['direct-integrations' => [
        'supported_lenders' => [
            LenderSlug::Westpac->value => [
                LenderFeature::CommercialSecured,
                LenderFeature::CommercialUnsecured,
            ],
        ],
    ]]);

    expect(app(ResolveSupportedDirectIntegrations::class)->__invoke())
        ->toEqual([
            new SupportedDirectIntegrationData(LenderSlug::Westpac, LenderFeature::CommercialSecured),
            new SupportedDirectIntegrationData(LenderSlug::Westpac, LenderFeature::CommercialUnsecured),
        ]);
});
