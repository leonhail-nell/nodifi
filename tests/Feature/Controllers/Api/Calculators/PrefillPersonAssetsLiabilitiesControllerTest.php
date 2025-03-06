<?php

declare(strict_types=1);

use App\Calculators\StatementsOfPosition\Controllers\PrefillPersonAssetsLiabilitiesController;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('Calculators', 'StatementOfPosition');

describe(PrefillPersonAssetsLiabilitiesController::class, function () {
    beforeEach(function () {
        $this->application = Application::factory()
            ->withPrimaryIndividualApplicant()
            ->create(
                [
                    'owner_user_id' => $this->resolveActor('user')->id,
                ]
            );

        Asset::factory()
            ->investmentPropertyWithFinancials($this->application)
            ->hasAttached($this->application->primaryApplicant())
            ->create([
                'asset_description' => null,
            ]);

        Asset::factory()
            ->for($this->application)
            ->hasAttached($this->application->primaryApplicant())
            ->personalAccount()
            ->create([
                'asset_description' => null,
            ]);
    });

    it('authorises the request', function () {
        patchJson(route('api.v2.applications.forms.feasibility.statement-of-position.people.prefill-input', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()?->id,
        ]))->assertUnauthorized();
    });

    it('validates the request data', function () {
        Passport::actingAs($this->resolveActor('user'));

        patchJson(route('api.v2.applications.forms.feasibility.statement-of-position.people.prefill-input', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()?->id,
        ]), [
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
        ])
            ->assertUnprocessable()
            ->assertValidationFields(
                'property.0.asset.description',
                'property.0.liability.description',
                'property.0.asset.amount',
                'property.0.liability.amount',
            );
    });

    it('will merged input for person with existing request data', function () {
        Passport::actingAs($this->resolveActor('user'));

        patchJson(route('api.v2.applications.forms.feasibility.statement-of-position.people.prefill-input', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()?->id,
        ]), [
            'name' => 'SOP Calculator',
            'description' => 'This is my cool calculator',
            'property' => [
                [
                    'asset' => [
                        'description' => 'Existing Property',
                        'amount' => 800_000,
                    ],
                    'liability' => [
                        'description' => 'Existing Mortgage',
                        'amount' => 460_000,
                    ],
                ],
            ],
        ])
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('property'))->toMatchArray([
                    [
                        'asset' => [
                            'description' => 'Existing Property',
                            'amount' => [
                                'value' => 800_000.00,
                                'currency' => '$800,000.00',
                            ],
                        ],
                        'liability' => [
                            'description' => 'Existing Mortgage',
                            'amount' => [
                                'value' => 460_000.00,
                                'currency' => '$460,000.00',
                            ],
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => 'Investment Property (262 Marion Road Netley South Australia 5037 Australia)',
                            'amount' => [
                                'value' => 450_000.00,
                                'currency' => '$450,000.00',
                            ],
                        ],
                        'liability' => [
                            'description' => 'Mortgage - Investment (Bank of Haydn)',
                            'amount' => [
                                'value' => 400_000.00,
                                'currency' => '$400,000.00',
                            ],
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '',
                            'amount' => null,
                        ],
                        'liability' => [
                            'description' => 'Line of Credit - Secured (CBA)',
                            'amount' => [
                                'value' => 47_456.00,
                                'currency' => '$47,456.00',
                            ],
                        ],
                    ],
                ])
                    ->and($response->json('cash'))->toMatchArray([
                        [
                            'asset' => [
                                'description' => 'Personal Account (Westpac)',
                                'amount' => [
                                    'value' => 54_321.00,
                                    'currency' => '$54,321.00',
                                ],
                            ],
                            'liability' => [
                                'description' => '',
                                'amount' => null,
                            ],
                        ],
                    ]);
            });
    });

    it('will merged input for person without existing request data', function () {
        Passport::actingAs($this->resolveActor('user'));

        patchJson(route('api.v2.applications.forms.feasibility.statement-of-position.people.prefill-input', [
            'application' => $this->application->guid,
            'person' => $this->application->primaryApplicant()?->id,
        ]))
            ->assertOk()
            ->tap(function ($response) {
                expect($response->json('property'))->toMatchArray([
                    [
                        'asset' => [
                            'description' => 'Investment Property (262 Marion Road Netley South Australia 5037 Australia)',
                            'amount' => [
                                'value' => 450_000.00,
                                'currency' => '$450,000.00',
                            ],
                        ],
                        'liability' => [
                            'description' => 'Mortgage - Investment (Bank of Haydn)',
                            'amount' => [
                                'value' => 400_000.00,
                                'currency' => '$400,000.00',
                            ],
                        ],
                    ],
                    [
                        'asset' => [
                            'description' => '',
                            'amount' => null,
                        ],
                        'liability' => [
                            'description' => 'Line of Credit - Secured (CBA)',
                            'amount' => [
                                'value' => 47_456.00,
                                'currency' => '$47,456.00',
                            ],
                        ],
                    ],
                ])
                    ->and($response->json('cash'))->toMatchArray([
                        [
                            'asset' => [
                                'description' => 'Personal Account (Westpac)',
                                'amount' => [
                                    'value' => 54_321.00,
                                    'currency' => '$54,321.00',
                                ],
                            ],
                            'liability' => [
                                'description' => '',
                                'amount' => null,
                            ],
                        ],
                    ]);
            });
    });
});
