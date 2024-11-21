<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Api\Calculators;

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('returns a download response', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.property-development-funding-worksheet.download'), [
            'calculatorName' => 'Cool Calculator',
            'address' => '123 Fake Street',
            'description' => 'I have all the properties',
            'properties' => [
                [
                    'index' => 0,
                    'typeOfProperty' => 'House',
                    'units' => 3,
                    'unitValue' => '450000',
                ],
                [
                    'index' => 2,
                    'typeOfProperty' => 'Apartment',
                    'units' => 1,
                    'unitValue' => '255000',
                ],
            ],
            'developmentCosts' => [
                'acquisition' => [
                    'landValuation' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'acquisitionCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'approvalCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'otherCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                ],
                'development' => [
                    'constructionCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'contingency' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'councilFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'consultants' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'statutoryCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'strataCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'managementFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'marketing' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'sellingCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'financingCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'openSpaceFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                ],
                'gst' => [
                    'totalCost' => '100000',
                    'contributions' => '50000',
                ],
                'capitalisedInterest' => [
                    'totalCost' => '100000',
                    'contributions' => '50000',
                ],
            ],
            'sellingPercentage' => 10.2,
            'totalPresales' => '400000',
        ])
        ->assertOk()
        ->assertDownload();
})->skip(
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);

it('validates input data', function () {
    Passport::actingAs($this->resolveActor('user'));

    $this
        ->postJson(route('api.v2.calculators.property-development-funding-worksheet.download'), [
            'calculatorName' => 'Cool Calculator',
            'address' => '123 Fake Street',
            'description' => 'I have all the properties',
            'properties' => [
                [
                    'index' => 0,
                    'units' => 3,
                    'unitValue' => '450000',
                ],
                [
                    'index' => 2,
                    'typeOfProperty' => 'Apartment',
                    'units' => 1,
                    'unitValue' => '255000',
                ],
            ],
            'developmentCosts' => [
                'acquisition' => [
                    'landValuation' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'acquisitionCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'approvalCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'otherCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                ],
                'development' => [
                    'constructionCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'contingency' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'councilFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'consultants' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'statutoryCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'strataCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'managementFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'marketing' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'sellingCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'financingCosts' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                    'openSpaceFees' => [
                        'totalCost' => '100000',
                        'contributions' => '50000',
                    ],
                ],
                'gst' => [
                    'totalCost' => '100000',
                    'contributions' => '50000',
                ],
                'capitalisedInterest' => [
                    'totalCost' => '100000',
                    'contributions' => '50000',
                ],
            ],
            'sellingPercentage' => 10.2,
            'totalPresales' => '400000',
        ])
        ->assertUnprocessable();
});
