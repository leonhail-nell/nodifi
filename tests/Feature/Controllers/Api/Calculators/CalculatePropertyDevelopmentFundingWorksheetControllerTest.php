<?php

declare(strict_types=1);

use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe('Calculate Property Development Funding Worksheet Endpoint', function () {
    it('authenticates the property development funding worksheet endpoint', function () {
        postJson(
            route('api.v2.calculators.property-development-funding-worksheet')
        )->assertUnauthorized();
    });

    it('returns property development funding worksheet output data', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.property-development-funding-worksheet'), [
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
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('returns property development funding worksheet output data with empty properties value', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.property-development-funding-worksheet'), [
                'calculatorName' => 'Cool Calculator',
                'address' => '123 Fake Street',
                'description' => 'I have all the properties',
                'properties' => [
                    [
                        'index' => 0,
                        'typeOfProperty' => null,
                        'units' => null,
                        'unitValue' => null,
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
            ]
        )
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('returns validations errors when incorrect request data provided', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.property-development-funding-worksheet'), [
                'calculatorName' => null,
                'properties' => [
                    [
                        'typeOfProperty' => 'House',
                        'units' => 3,
                    ],
                ],
                'sellingPercentage' => 'ads',
                'totalPresales' => 'asdasdas',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'developmentCosts.capitalisedInterest.contributions',
                'developmentCosts.capitalisedInterest.totalCost',
                'developmentCosts.gst.contributions',
                'developmentCosts.gst.totalCost',
                'properties.0.index',
            );
    });
});
