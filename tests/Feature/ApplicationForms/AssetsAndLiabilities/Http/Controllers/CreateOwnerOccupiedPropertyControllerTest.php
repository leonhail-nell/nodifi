<?php

declare(strict_types=1);

use App\Enums\Kind;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

it('creates an asset of kind owner occupied property', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.store', [
            'application' => $application->guid,
        ]),
        data: [
            'assignedTo' => [
                $person1->id,
                $person2->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'value' => '425000.12',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'postcode' => '5000',
                'state' => (string) State::southAustralia(),
            ],
            'liabilities' => [
                [
                    'amountOwing' => '200000',
                    'amountFinanced' => '220000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => true,
                    'paymentAmount' => '1800.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'amountOwing' => '210000',
                    'amountFinanced' => '230000',
                    'financialInstitution' => (string) FinancialInstitution::CBA(),
                    'otherInstitution' => null,
                    'toBePaidOut' => false,
                    'paymentAmount' => '2900.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response->json('assignedTo'))->toBe([
                $person1->id,
                $person2->id,
            ]);
        })
        ->assertJson(
            [
                'kind' => (string) Kinds\Asset::ownerOccupied(),
                'value' => [
                    'value' => '425000.12',
                    'currency' => '$425,000.12',
                ],
                'isOwnedOutright' => false,
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'postcode' => '5000',
                    'state' => 'South Australia',
                    'country' => null,
                    'fullAddress' => '123 Fake Street, Adelaide, South Australia, 5000',
                    'addressLine1' => '123 Fake Street',
                    'addressLine2' => 'Adelaide, South Australia, 5000',
                ],
                'liabilities' => [
                    [
                        'kind' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                        'amountOwing' => [
                            'value' => '200000.00',
                            'currency' => '$200,000.00',
                        ],
                        'amountFinanced' => [
                            'value' => '220000.00',
                            'currency' => '$220,000.00',
                        ],
                        'financialInstitution' => 'Other',
                        'otherInstitution' => 'Bank of James',
                        'toBePaidOut' => true,
                        'paymentAmount' => [
                            'value' => '1800.50',
                            'currency' => '$1,800.50',
                        ],
                        'paymentFrequency' => 'Monthly',
                    ],
                    [
                        'kind' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                        'amountOwing' => [
                            'value' => '210000.00',
                            'currency' => '$210,000.00',
                        ],
                        'amountFinanced' => [
                            'value' => '230000.00',
                            'currency' => '$230,000.00',
                        ],
                        'financialInstitution' => 'CBA',
                        'otherInstitution' => '',
                        'toBePaidOut' => false,
                        'paymentAmount' => [
                            'value' => '2900.50',
                            'currency' => '$2,900.50',
                        ],
                        'paymentFrequency' => 'Monthly',
                    ],
                ],
            ]
        );
});

it('creates an asset of kind owner occupied property for business', function () {
    $application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->businesses()->save(
        $business = Business::factory()->create(),
    );

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.store', [
            'application' => $application->guid,
        ]),
        data: [
            'assignedTo' => [
                $business->id,
            ],
            'assignedToKind' => Kind::Business->value,
            'value' => '425000.12',
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'postcode' => '5000',
                'state' => (string) State::southAustralia(),
            ],
            'liabilities' => [
                [
                    'amountOwing' => '200000',
                    'amountFinanced' => '220000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => true,
                    'paymentAmount' => '1800.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'amountOwing' => '210000',
                    'amountFinanced' => '230000',
                    'financialInstitution' => (string) FinancialInstitution::CBA(),
                    'otherInstitution' => null,
                    'toBePaidOut' => false,
                    'paymentAmount' => '2900.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
            ],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($business) {
            expect($response->json('assignedTo'))->toBe([
                $business->id,
            ]);
        })
        ->assertJson(
            [
                'kind' => (string) Kinds\Asset::ownerOccupied(),
                'value' => [
                    'value' => '425000.12',
                    'currency' => '$425,000.12',
                ],
                'isOwnedOutright' => false,
                'address' => [
                    'streetNumber' => '123',
                    'streetName' => 'Fake',
                    'streetType' => 'Street',
                    'suburb' => 'Adelaide',
                    'postcode' => '5000',
                    'state' => 'South Australia',
                    'country' => null,
                    'fullAddress' => '123 Fake Street, Adelaide, South Australia, 5000',
                    'addressLine1' => '123 Fake Street',
                    'addressLine2' => 'Adelaide, South Australia, 5000',
                ],
                'liabilities' => [
                    [
                        'kind' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                        'amountOwing' => [
                            'value' => '200000.00',
                            'currency' => '$200,000.00',
                        ],
                        'amountFinanced' => [
                            'value' => '220000.00',
                            'currency' => '$220,000.00',
                        ],
                        'financialInstitution' => 'Other',
                        'otherInstitution' => 'Bank of James',
                        'toBePaidOut' => true,
                        'paymentAmount' => [
                            'value' => '1800.50',
                            'currency' => '$1,800.50',
                        ],
                        'paymentFrequency' => 'Monthly',
                    ],
                    [
                        'kind' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                        'amountOwing' => [
                            'value' => '210000.00',
                            'currency' => '$210,000.00',
                        ],
                        'amountFinanced' => [
                            'value' => '230000.00',
                            'currency' => '$230,000.00',
                        ],
                        'financialInstitution' => 'CBA',
                        'otherInstitution' => '',
                        'toBePaidOut' => false,
                        'paymentAmount' => [
                            'value' => '2900.50',
                            'currency' => '$2,900.50',
                        ],
                        'paymentFrequency' => 'Monthly',
                    ],
                ],
            ]
        );
});

it('creates an asset of kind owner occupied property without a liability or address', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.store', [
            'application' => $application->guid,
        ]),
        data: [
            'assignedTo' => [
                $person1->id,
                $person2->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'value' => '425000.12',
            'address' => null,
            'liabilities' => [],
        ]
    )
        ->assertCreated()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response->json('assignedTo'))->toBe([
                $person1->id,
                $person2->id,
            ]);
        })
        ->assertJson(
            [
                'kind' => (string) Kinds\Asset::ownerOccupied(),
                'value' => [
                    'value' => '425000.12',
                    'currency' => '$425,000.12',
                ],
                'isOwnedOutright' => false,
                'address' => [
                    'streetNumber' => '',
                    'streetName' => '',
                    'streetType' => '',
                    'suburb' => '',
                    'postcode' => '',
                    'state' => '',
                    'country' => null,
                    'fullAddress' => '',
                    'addressLine1' => '',
                    'addressLine2' => '',
                ],
                'liabilities' => [],
            ]
        );
});
