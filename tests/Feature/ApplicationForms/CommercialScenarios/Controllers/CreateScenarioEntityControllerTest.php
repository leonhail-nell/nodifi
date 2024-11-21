<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\CommericalScenarios\Controllers;

use App\ApplicationForms\CommercialScenarios\Controllers\CreateScenarioEntityController;
use App\Enums\CommercialLending\Product;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialScenario;
use App\Models\Application\CommercialScenarioEntity;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Pest\Laravel\withoutExceptionHandling;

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
});

describe(CreateScenarioEntityController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()->associate($this->resolveActor('admin'))
            ->save();

        postJson(route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
            'application' => $this->application->guid,
            'commercialScenario' => $this->scenario->id,
        ]))->assertForbidden();
    });

    it('creates an empty scenario entity', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $business = Business::factory()
                    ->for($this->application)
                    ->create()->id,
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->business->id->toBe($business)
                    ->existingLending->value->toBe('0.00')
                    ->existingRepayment->value->toBe('0.00')
                    ->proposedLending->value->toBe('0.00')
                    ->proposedRepayment->value->toBe('0.00')
                    ->facilities->toEqualCanonicalizing([])
                    ->securities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('creates a filled scenario entity', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $business = Business::factory()
                    ->for($this->application)
                    ->create()->id,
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
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->business->id->toBe($business)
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

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('creates a partially filled scenario entity with nulls', function () {
        withoutExceptionHandling();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()
                    ->for($this->application)
                    ->create()->id,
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
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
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
                    ]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('creates a partially filled scenario entity', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()
                    ->for($this->application)
                    ->create()->id,
                'facilities' => [
                    [
                        'key' => 'F1',
                        'product' => Product::SMSF->value,
                        'lender' => 'Some Lender String',
                        'existingLoan' => '10000.00',
                        'existingRepayment' => '20000.00',
                        'securedBy' => ['S2'],
                    ],
                    [
                        'key' => 'F2',
                        'existingLoan' => '100000.00',
                        'existingRepayment' => '200000.00',
                        'proposedLoan' => '300000.00',
                        'proposedRepayment' => '400000.00',
                    ],
                ],
                'securities' => [
                    [
                        'key' => 'S2',
                    ],
                    [
                        'key' => 'S1',
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->existingLending->value->toBe('110000.00')
                    ->existingRepayment->value->toBe('220000.00')
                    ->proposedLending->value->toBe('300000.00')
                    ->proposedRepayment->value->toBe('400000.00')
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
                        'proposedLoan' => null,
                        'proposedRepayment' => null,
                        'lender' => 'Some Lender String',
                        'securedBy' => [
                            'S2',
                        ],
                    ])
                    ->facilities->{1}->toBe([
                        'key' => 'F2',
                        'product' => null,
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
                        'lender' => '',
                        'securedBy' => [],
                    ])
                    ->securities->toBe([
                        [
                            'key' => 'S2',
                            'description' => '',
                        ],
                        [
                            'key' => 'S1',
                            'description' => '',
                        ],
                    ]);
            });

        expect(CommercialScenarioEntity::count())->toBe(3);
    });

    it('fails if the securities and facilities are mismatched', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()
                    ->for($this->application)
                    ->create()->id,
                'facilities' => [
                    [
                        'key' => 'F1',
                        'securedBy' => ['S2'],
                    ],
                    [
                        'key' => 'F2',
                        'securedBy' => ['S2', 'S1', 'S3'],
                    ],
                ],
                'securities' => [
                    [
                        'key' => 'S2',
                    ],
                    [
                        'key' => 'S1',
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('facilities');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('requires valid fields', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()
                    ->for($this->application)
                    ->create()->id,
                'facilities' => [
                    [
                        'product' => 'foo',
                        'existingLoan' => 'asdf',
                        'existingRepayment' => 'asdf',
                        'proposedLoan' => 'asdf',
                        'proposedRepayment' => 'asdf',
                    ],
                ],
                'securities' => [
                    [
                        'description' => 'This is S2.',
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields(
                'facilities.0.key',
                'facilities.0.product',
                'facilities.0.existingLoan',
                'facilities.0.existingRepayment',
                'facilities.0.proposedLoan',
                'facilities.0.proposedRepayment',
                'securities.0.key'
            );

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business isnt for the application', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => Business::factory()->create()->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business already has an entity for this scenario', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $this->scenario->commercialScenarioEntities->first()->business->id,
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business is invalid', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => '1234',
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('fails if the business is missing', function () {
        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: []
        )
            ->assertUnprocessable()
            ->assertValidationFields('businessId');

        expect(CommercialScenarioEntity::count())->toBe(2);
    });

    it('creates a scenario entity for a business with previously deleted scenario entities', function () {
        $entity = $this->scenario->commercialScenarioEntities->first();

        $business = $entity->business;

        $entity->delete();

        postJson(
            uri: route('api.v2.applications.forms.commercial-scenarios.commercial-scenario-entities.store', [
                'application' => $this->application->guid,
                'commercialScenario' => $this->scenario->id,
            ]),
            data: [
                'businessId' => $business->id,
            ]
        )
            ->assertCreated()
            ->tap(function (TestResponse $response) use ($business) {
                expect($response->json())
                    ->id->not->toBeNull()
                    ->business->id->toBe($business->id)
                    ->existingLending->value->toBe('0.00')
                    ->existingRepayment->value->toBe('0.00')
                    ->proposedLending->value->toBe('0.00')
                    ->proposedRepayment->value->toBe('0.00')
                    ->facilities->toEqualCanonicalizing([])
                    ->securities->toEqualCanonicalizing([]);
            });

        expect(CommercialScenarioEntity::count())->toBe(2);
    });
});
