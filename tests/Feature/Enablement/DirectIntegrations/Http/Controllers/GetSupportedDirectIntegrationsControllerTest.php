<?php

declare(strict_types=1);

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('returns the correct payload structure', function () {
    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor = test()->resolveActor('user'))
        ->create();

    $application->loan->update([
        'actual_lender_id' => Lender::firstWhere('slug', LenderSlug::Westpac)->id,
    ]);

    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Westpac->value => [
            LenderFeature::CommercialSecured,
            LenderFeature::ConsumerSecured,
        ],
        LenderSlug::Pepper->value => [
            LenderFeature::ConsumerSecured,
        ],
    ]]);

    actingAs($actor);

    getJson(route('api.v2.applications.enablement.direct-integrations.supported', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->applicationSetup->toBe('Westpac Secured')
            ->supportedLenders->toEqual([
                [
                    'name' => 'Westpac',
                    'slug' => 'westpac',
                    'supportsConsumerSecured' => true,
                    'supportsConsumerUnsecured' => false,
                    'supportsCommercialSecured' => true,
                    'supportsCommercialUnsecured' => false,
                ],
                [
                    'name' => 'Pepper',
                    'slug' => 'pepper',
                    'supportsConsumerSecured' => true,
                    'supportsConsumerUnsecured' => false,
                    'supportsCommercialSecured' => false,
                    'supportsCommercialUnsecured' => false,
                ],
            ])
        );
});

it('supports blank application', function () {
    $application = Application::factory()
        ->owned($actor = test()->resolveActor('user'))
        ->create();

    actingAs($actor);

    getJson(route('api.v2.applications.enablement.direct-integrations.supported', [
        'application' => $application->guid,
    ]))
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->applicationSetup->toBe('Unknown Lender')
        );
});
