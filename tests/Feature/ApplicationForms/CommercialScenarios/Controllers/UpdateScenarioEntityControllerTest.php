<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\UpdateScenarioController;
use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    Passport::actingAs($this->actor = $this->resolveActor('user'));

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor,
    ]);

    $this->scenario = CommercialScenario::factory()
        ->for($this->application)
        ->withEntity()
        ->withEntity()
        ->create();

    $this->entity = $this->scenario->commercialScenarioEntities->first();
});

describe(UpdateScenarioController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        patchJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
            'commercialScenarioEntity' => $this->entity->id,
        ]))->assertForbidden();
    });

    it('updates a scenario entity', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'facilities' => [
                    [
                        'key' => 'F1',
                        'product' => Product::SMSF->value,
                        'lender' => 'Some Lender String',
                        'existingLoan' => '10000.00',
                        'existingRepayment' => '20000.00',
                        'proposedLoan' => '30000.00',
                        'proposedRepayment' => '40000.00',
                        'securedBy' => ['S2'],
                    ],
                    [
                        'key' => 'F2',
                        'product' => Product::LOC->value,
                        'lender' => 'Some Other Lender String',
                        'existingLoan' => '100000.00',
                        'existingRepayment' => '200000.00',
                        'proposedLoan' => '300000.00',
                        'proposedRepayment' => '400000.00',
                        'securedBy' => ['S2', 'S1'],
                    ],
                ],
                'securities' => [
                    [
                        'key' => 'S2',
                        'description' => 'This is S2.',
                    ],
                    [
                        'key' => 'S1',
                        'description' => 'This is S1.',
                    ],
                ],
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->entity->id)
                    ->existingLending->value->toBe('110000.00')
                    ->existingRepayment->value->toBe('220000.00')
                    ->proposedLending->value->toBe('330000.00')
                    ->proposedRepayment->value->toBe('440000.00')
                    ->facilities->{0}->toBe([
                        'key' => 'F1',
                        'product' => Product::SMSF->value,
                        'existingLoan' => [
                            'value' => '10000.00',
                            'currency' => '$10,000.00',
                        ],
                        'existingRepayment' => [
                            'value' => '20000.00',
                            'currency' => '$20,000.00',
                        ],
                        'proposedLoan' => [
                            'value' => '30000.00',
                            'currency' => '$30,000.00',
                        ],
                        'proposedRepayment' => [
                            'value' => '40000.00',
                            'currency' => '$40,000.00',
                        ],
                        'lender' => 'Some Lender String',
                        'securedBy' => [
                            'S2',
                        ],
                    ])
                    ->facilities->{1}->toBe([
                        'key' => 'F2',
                        'product' => Product::LOC->value,
                        'existingLoan' => [
                            'value' => '100000.00',
                            'currency' => '$100,000.00',
                        ],
                        'existingRepayment' => [
                            'value' => '200000.00',
                            'currency' => '$200,000.00',
                        ],
                        'proposedLoan' => [
                            'value' => '300000.00',
                            'currency' => '$300,000.00',
                        ],
                        'proposedRepayment' => [
                            'value' => '400000.00',
                            'currency' => '$400,000.00',
                        ],
                        'lender' => 'Some Other Lender String',
                        'securedBy' => [
                            'S2',
                            'S1',
                        ],
                    ])
                    ->securities->toBe([
                        [
                            'key' => 'S2',
                            'description' => 'This is S2.',
                        ],
                        [
                            'key' => 'S1',
                            'description' => 'This is S1.',
                        ],
                    ]);
            });
    });

    it('does not update fields that are not present', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: []
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->entity->id)
                    ->existingLending->value->toBe('600000.00')
                    ->existingRepayment->value->toBe('800000.00')
                    ->proposedLending->value->toBe('1000000.00')
                    ->proposedRepayment->value->toBe('1200000.00')
                    ->facilities->toHaveCount(2)
                    ->securities->toHaveCount(2);
            });
    });

    it('updates fields to null', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'facilities' => [
                    [
                        'key' => 'F1',
                        'product' => null,
                        'lender' => null,
                        'existingLoan' => null,
                        'existingRepayment' => null,
                        'proposedLoan' => null,
                        'proposedRepayment' => null,
                        'securedBy' => null,
                    ],
                ],
                'securities' => [
                    [
                        'key' => 'S1',
                        'description' => null,
                    ],
                ],
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->toBe($this->entity->id)
                    ->existingLending->value->toBe('0.00')
                    ->existingRepayment->value->toBe('0.00')
                    ->proposedLending->value->toBe('0.00')
                    ->proposedRepayment->value->toBe('0.00')
                    ->facilities->{0}->toBe([
                        'key' => 'F1',
                        'product' => null,
                        'existingLoan' => null,
                        'existingRepayment' => null,
                        'proposedLoan' => null,
                        'proposedRepayment' => null,
                        'lender' => '',
                        'securedBy' => [],
                    ])
                    ->securities->toBe([
                        [
                            'key' => 'S1',
                            'description' => '',
                        ],
                    ])
                    ->facilities->toHaveCount(1)
                    ->securities->toHaveCount(1);
            });
    });

    it('updates facilities and securities to null', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'facilities' => null,
                'securities' => null,
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->facilities->toHaveCount(0)
                    ->securities->toHaveCount(0);
            });
    });

    it('can change the business', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'businessId' => $business = Business::factory()
                    ->for($this->application)
                    ->create()
                    ->id,
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())->business->id->toBe($business);
            });
    });

    it('does not allow updating facilities when the update would cause them to be secured by invalid securities', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'facilities' => [
                    [
                        'key' => 'F1',
                        'product' => null,
                        'lender' => null,
                        'existingLoan' => null,
                        'existingRepayment' => null,
                        'proposedLoan' => null,
                        'proposedRepayment' => null,
                        'securedBy' => ['S3'],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('facilities');

        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'securities' => [
                    [
                        'key' => 'S1',
                        'description' => '',
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('facilities');
    });

    it('accepts empty array for securities', function () {
        patchJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.update', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
                'commercialScenarioEntity' => $this->entity->id,
            ]),
            data: [
                'securities' => [],
            ]
        )
            ->assertOk()
            ->tap(function (TestResponse $response) {
                expect($response->json())->securities->toEqual([]);
            });
    });
});
