<?php

declare(strict_types=1);

use App\Enums\Kind;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('updates an asset of kind owner occupied property', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->ownerOccupiedPropertyWithFinancials()->create())->refresh();

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    $application->liabilities()->saveMany($asset->liabilities);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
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
                    'id' => $asset->liabilities->get(0)->id,
                    'amountOwing' => '200000',
                    'amountFinanced' => '220000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => true,
                    'paymentAmount' => '1800.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'amountOwing' => '400000',
                    'amountFinanced' => '440000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => false,
                    'paymentAmount' => '3600.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'id' => $asset->liabilities->get(1)->id,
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
        ->assertOk()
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
                ],
                'liabilities' => [
                    [
                        'id' => $asset->liabilities->get(0)->id,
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
                        'id' => $asset->liabilities->get(1)->id,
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
                    [
                        'kind' => (string) Kinds\Liability::mortgageOwnerOccupied(),
                        'amountOwing' => [
                            'value' => '400000.00',
                            'currency' => '$400,000.00',
                        ],
                        'amountFinanced' => [
                            'value' => '440000.00',
                            'currency' => '$440,000.00',
                        ],
                        'financialInstitution' => 'Other',
                        'otherInstitution' => 'Bank of James',
                        'toBePaidOut' => false,
                        'paymentAmount' => [
                            'value' => '3600.50',
                            'currency' => '$3,600.50',
                        ],
                        'paymentFrequency' => 'Monthly',
                    ],
                ],
            ]
        );

    expect(Asset::count())->toBeOne();
    expect(Liability::count())->toBe(3);
    expect(Expense::count())->toBe(3);
    expect(Asset::first())
        ->liabilities->toHaveCount(3)
        ->liabilities->flatMap->expenses->toHaveCount(3)
        ->address->not->toBeNull()
        ->people->toHaveCount(2);
});

it('updates an asset of kind owner occupied property without a liability or address', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::ownerOccupied(),
    ]));

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    $asset->people()->saveMany([
        $person1,
        $person2,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'assignedTo' => [
                $person1->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'value' => '425000.12',
            'address' => null,
            'liabilities' => [],
        ]
    )
        ->assertOk()
        ->assertExactJson(
            [
                'id' => $asset->refresh()->id,
                'kind' => (string) Kinds\Asset::ownerOccupied(),
                'assignedToKind' => Kind::Person->value,
                'value' => [
                    'value' => '425000.12',
                    'currency' => '$425,000.12',
                ],
                'assignedTo' => [
                    $person1->id,
                ],
                'isOwnedOutright' => false,
                'address' => [
                    'id' => $asset->address->id,
                    'streetNumber' => '',
                    'streetName' => '',
                    'streetType' => '',
                    'suburb' => '',
                    'postcode' => '',
                    'state' => null,
                    'country' => null,
                    'fullAddress' => '',
                    'addressLine1' => '',
                    'addressLine2' => '',
                ],
                'liabilities' => [],
            ]
        );

    expect(Asset::count())->toBeOne();
    expect(Liability::count())->toBe(0);
    expect(Expense::count())->toBe(0);
    expect(Asset::first())
        ->liabilities->toHaveCount(0)
        ->liabilities->flatMap->expenses->toHaveCount(0)
        ->address->not->toBeNull()
        ->people->toHaveCount(1);
});

it('removes address, people, and liabilities that are not in the request', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->ownerOccupiedPropertyWithFinancials()->create())->refresh();

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'assignedTo' => [
                $person2->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'value' => '425000.12',
            'address' => [
                'streetNumber' => '',
                'streetName' => '',
                'streetType' => '',
                'suburb' => '',
                'postcode' => '',
                'state' => null,
            ],
            'liabilities' => [],
        ]
    )
        ->assertOk()
        ->assertJsonCount(0, 'liabilities')
        ->assertJson(
            [
                'id' => $asset->refresh()->id,
                'kind' => (string) Kinds\Asset::ownerOccupied(),
                'value' => [
                    'value' => '425000.12',
                    'currency' => '$425,000.12',
                ],
                'assignedTo' => [
                    $person2->id,
                ],
                'isOwnedOutright' => false,
                'address' => [
                    'streetNumber' => '',
                    'streetName' => '',
                    'streetType' => '',
                    'suburb' => '',
                    'postcode' => '',
                    'state' => '',
                ],
            ]
        );

    expect(Asset::count())->toBeOne();
    expect(Liability::count())->toBe(0);
    expect(Expense::count())->toBe(0);
    expect(Asset::first())
        ->liabilities->toHaveCount(0)
        ->liabilities->flatMap->expenses->toHaveCount(0)
        ->address->not->toBeNull()
        ->people->toHaveCount(1);
});

it('sets the property to owned outright', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::ownerOccupied(),
    ]));

    $application->people()->saveMany([
        $person1 = Person::factory()->create(),
        $person2 = Person::factory()->create(),
    ]);

    $asset->people()->saveMany([
        $person1,
        $person2,
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.owner-occupied-properties.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'assignedTo' => [
                $person1->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'value' => '425000.12',
            'ownedOutright' => true,
            'address' => null,
            'liabilities' => [],
        ]
    )
        ->assertOk()
        ->assertJsonPath('isOwnedOutright', true);
});
