<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Controllers\DownloadStatementOfPositionController;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

describe(DownloadStatementOfPositionController::class, function () {
    it('returns a download response', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
                'name' => 'Calculate ME!',
                'description' => 'Lets see how we are going!',
                'cash' => [
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 1_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 42_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'property' => [
                    [
                        'asset' => [
                            'description' => '123 Fake Street Adelaide SA 5000',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'description' => 'Mortgages',
                            'amount' => 400_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '132 Fake Street Adelaide SA 5000',
                            'amount' => 1_200_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'investment' => [
                    [
                        'asset' => [
                            'description' => 'Crypto',
                            'amount' => 20_000,
                        ],
                        'liability' => [
                            'description' => 'Investment',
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
                            'description' => 'Loan',
                            'amount' => 10_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Boat',
                            'amount' => 50_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'business' => [
                    [
                        'asset' => [
                            'description' => 'Cool Startup',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'description' => 'Investment',
                            'amount' => 400_000,
                        ],
                    ],
                ],
                'other' => [
                    [
                        'asset' => [
                            'description' => null,
                            'amount' => null,
                        ],
                        'liability' => [
                            'description' => 'Hospital Bills',
                            'amount' => 10_000,
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );

    it('validates the input data', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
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

    it('handles an empty name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $this
            ->postJson(route('api.v2.calculators.statement-of-position.download'), [
                'name' => '',
                'description' => '',
                'cash' => [
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 1_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Savings',
                            'amount' => 42_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'property' => [
                    [
                        'asset' => [
                            'description' => '123 Fake Street Adelaide SA 5000',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'description' => 'Mortgages',
                            'amount' => 400_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '132 Fake Street Adelaide SA 5000',
                            'amount' => 1_200_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'investment' => [
                    [
                        'asset' => [
                            'description' => 'Crypto',
                            'amount' => 20_000,
                        ],
                        'liability' => [
                            'description' => 'Investment',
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
                            'description' => 'Loan',
                            'amount' => 10_000,
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Boat',
                            'amount' => 50_000,
                        ],
                        'liability' => [
                            'description' => null,
                            'amount' => null,
                        ],
                    ],
                ],
                'business' => [
                    [
                        'asset' => [
                            'description' => 'Cool Startup',
                            'amount' => 1_000_000,
                        ],
                        'liability' => [
                            'description' => 'Investment',
                            'amount' => 400_000,
                        ],
                    ],
                ],
                'other' => [
                    [
                        'asset' => [
                            'description' => null,
                            'amount' => null,
                        ],
                        'liability' => [
                            'description' => 'Hospital Bills',
                            'amount' => 10_000,
                        ],
                    ],
                ],
            ])
            ->assertOk()
            ->assertDownload();
    })->skip(
        conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
        message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
    );
});
