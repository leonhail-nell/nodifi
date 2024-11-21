<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Controllers\CalculateStatementOfPositionController;
use App\Calculators\StatementsOfPosition\Data\Output;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(CalculateStatementOfPositionController::class, function () {
    it('authenticates the state of position endpoint', function () {
        postJson(
            route('api.v2.calculators.statement-of-position')
        )->assertUnauthorized();
    });

    it('validates the form inputs', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            route('api.v2.calculators.statement-of-position'), [
                'name' => 'SOP Calculator',
                'description' => 'This is my cool calculator',
                'property' => [
                    [
                        'asset' => [
                            'description' => 12,
                            'amount' => '$1_000_000',
                        ],
                        'liability' => [
                            'description' => 233,
                            'amount' => '133dd400_000',
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'property.0.asset.description',
                'property.0.liability.description',
                'property.0.asset.amount',
                'property.0.liability.amount',
            );
    });

    it('outputs the correctly calculated values', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position'), [
                'name' => 'Calculate ME!',
                'description' => 'Lets see how we are going!',
                'cash' => [
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 1_000,
                        ],
                        'liability' => [],
                    ],
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 42_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'property' => [
                    [
                        'asset' => [
                            'description' => '123 Fake Street Adelaide SA 5000',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'Mortgages',
                            'amount' => 400_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '132 Fake Street Adelaide SA 5000',
                            'amount' => 1_200_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'investment' => [
                    [
                        'asset' => [
                            'description' => 'Crypto',
                            'amount' => 20_000,
                        ],
                        'liability' => [
                            'category' => 'Investment',
                            'amount' => 15_000,
                        ],
                    ],
                ],
                'vehicle' => [
                    [
                        'asset' => [
                            'description' => 'CAr',
                            'amount' => 25_000,
                        ],
                        'liability' => [
                            'category' => 'Loan',
                            'amount' => 10_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Boat',
                            'amount' => 50_000,
                        ],
                        'liability' => [],
                    ],
                ],
                'business' => [
                    [
                        'asset' => [
                            'description' => 'Cool Startup',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'Investment',
                            'amount' => 400_000,
                        ],
                    ],
                ],
                'other' => [
                    [
                        'asset' => [],
                        'liability' => [
                            'category' => 'Hospital Bills',
                            'amount' => 10_000,
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->tap(function ($response) {
                expect($response)
                    ->toHaveDataStructure(Output::class)
                    ->and($response->json())
                    ->cash->assetTotal->value->toBe('43000.00')
                    ->cash->liabilityTotal->value->toBe('0.00')
                    ->property->assetTotal->value->toBe('2200000.00')
                    ->property->liabilityTotal->value->toBe('400000.00')
                    ->investment->assetTotal->value->toBe('20000.00')
                    ->investment->liabilityTotal->value->toBe('15000.00')
                    ->vehicle->assetTotal->value->toBe('75000.00')
                    ->vehicle->liabilityTotal->value->toBe('10000.00')
                    ->business->assetTotal->value->toBe('1000000.00')
                    ->business->liabilityTotal->value->toBe('400000.00')
                    ->other->assetTotal->value->toBe('0.00')
                    ->other->liabilityTotal->value->toBe('10000.00')
                    ->assetsAmount->value->toBe('3338000.00')
                    ->liabilitiesAmount->value->toBe('835000.00')
                    ->netPosition->value->toBe('2503000.00');
            });
    });

    it('handles an empty name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position'), [
                'name' => '',
                'description' => '',
                'property' => [
                    [
                        'asset' => [
                            'description' => '123 Fake Street Adelaide SA 5000',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'Mortgages',
                            'amount' => 400_000,
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });

    it('maintains asset and liability pairing even if empty rows', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position'), [
                'name' => '',
                'description' => '',
                'property' => [
                    [
                        'asset' => [
                            'description' => 'line 1',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'category' => 'line 1',
                            'amount' => 400_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'line 2',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [],
                    ],
                    [
                        'asset' => [],
                        'liability' => [],
                    ],
                    [
                        'asset' => [],
                        'liability' => [
                            'description' => 'line 4',
                            'amount' => 1_000_000,
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->tap(fn ($response) => expect($response)->toMatchSnapshot());
    });
});
