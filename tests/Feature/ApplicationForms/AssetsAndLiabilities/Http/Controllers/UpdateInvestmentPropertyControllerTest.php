<?php

declare(strict_types=1);

use App\Enums\Kind;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\State;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    $this->application->people()->saveMany([
        $this->primaryPerson = Person::factory()->applicant()->create(),
        $this->secondaryPerson = Person::factory()->nonPrimaryApplicant()->create(),
    ]);

    $this->asset = Asset::factory()
        ->investmentPropertyWithFinancials($this->application)
        ->create();

    Passport::actingAs($this->actor);
});

it('saves asset details', function () {
    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'value' => '123.45',
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
        ]
    )
        ->assertOk()
        ->assertJson([
            'id' => $this->asset->id,
            'value' => [
                'value' => '123.45',
            ],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
        ]);
});

it('saves asset address details', function () {
    $address = $this->asset->refresh()->address;

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'address' => [
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'postcode' => '5000',
                'state' => (string) State::southAustralia(),
            ],
        ]
    )
        ->assertOk()
        ->assertJson([
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'address' => [
                'id' => $address->id,
                'streetNumber' => '123',
                'streetName' => 'Fake',
                'streetType' => 'Street',
                'suburb' => 'Adelaide',
                'postcode' => '5000',
                'state' => 'South Australia',
            ],
        ]);
});

it('saves multiple liabilities', function () {
    $liability1 = $this->asset->refresh()->liabilities->get(0);
    $liability2 = $this->asset->refresh()->liabilities->get(1);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [
                [
                    'id' => $liability1->id,
                    'kind' => (string) Kinds\Liability::lineOfCreditSecured(),
                    'amountOwing' => '200000',
                    'amountFinanced' => '220000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => true,
                    'paymentAmount' => '1800.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'id' => $liability2->id,
                    'kind' => (string) Kinds\Liability::mortgageInvestment(),
                    'amountOwing' => '400000',
                    'amountFinanced' => '440000',
                    'financialInstitution' => (string) FinancialInstitution::CBA(),
                    'otherInstitution' => null,
                    'toBePaidOut' => false,
                    'paymentAmount' => '3600.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
            ],
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
        ]
    )
        ->assertOk()
        ->assertJson([
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'liabilities' => [
                [
                    'id' => $liability1->id,
                    'kind' => (string) Kinds\Liability::lineOfCreditSecured(),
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
                    'id' => $liability2->id,
                    'kind' => (string) Kinds\Liability::mortgageInvestment(),
                    'amountOwing' => [
                        'value' => '400000.00',
                        'currency' => '$400,000.00',
                    ],
                    'amountFinanced' => [
                        'value' => '440000.00',
                        'currency' => '$440,000.00',
                    ],
                    'financialInstitution' => 'CBA',
                    'otherInstitution' => '',
                    'toBePaidOut' => false,
                    'paymentAmount' => [
                        'value' => '3600.50',
                        'currency' => '$3,600.50',
                    ],
                    'paymentFrequency' => 'Monthly',
                ],
            ],
        ]);
});

it('saves the income', function () {
    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '800.00',
                'split' => [
                    'primary' => [
                        'percentage' => 50,
                    ],
                ],
            ],
        ]
    )
        ->assertOk()
        ->assertJson([
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => [
                    'value' => '800.00',
                ],
                'split' => [
                    'splitRentalIncome' => true,
                    'primaryPerson' => [
                        'percentage' => 50,
                        'amount' => [
                            'value' => '400.00',
                        ],
                    ],
                    'secondaryPerson' => [
                        'percentage' => 50,
                    ],
                ],
            ],
        ]);

    expect(Income::count())->toBe(1);
});

it('updates the income for commercial asset application', function () {
    $application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    $asset = Asset::factory()
        ->investmentProperty()
        ->create();

    $application->people()->saveMany([
        $person = Person::factory()->director()->create(),
    ]);

    FinancialObject::from($asset)->attachApplication($application);

    Passport::actingAs($this->actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $person->id,
            ],
            'assignedToKind' => Kind::Person->value,
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '50.00',
                'split' => [
                    'primary' => [
                        'percentage' => 50,
                    ],
                ],
            ],
        ]
    )
        ->assertOk()
        ->assertJson([
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => [
                    'value' => '50.00',
                    'currency' => '$50.00',
                ],
                'split' => [
                    'splitRentalIncome' => false,
                    'primaryPerson' => [
                        'percentage' => 100,
                        'amount' => [
                            'value' => '50.00',
                            'currency' => '$50.00',
                        ],
                    ],
                    'secondaryPerson' => [
                        'percentage' => 0,
                        'amount' => [
                            'value' => '0.00',
                            'currency' => '$0.00',
                        ],
                    ],
                ],
            ],
        ]);
});

it('saves an asset without an income', function () {
    $this->asset->incomes()->delete();

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
        ]
    )
        ->assertOk();

    expect(Income::count())->toBe(0);
});

it('removes an income', function () {
    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
        ]
    )
        ->assertOk();

    expect(Income::count())->toBe(0);
});

it('removes a person', function () {
    $this->asset->people()->detach();

    FinancialObject::from($this->asset)
        ->attachParties([
            $this->primaryPerson,
            $this->secondaryPerson,
        ]);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.update', [
            'application' => $this->application->guid,
            'asset' => $this->asset->id,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->secondaryPerson->id,
            ],
            'assignedToKind' => Kind::Person->value,
        ]
    )
        ->assertOk()
        ->assertJsonPath('assignedTo', [
            $this->secondaryPerson->id,
        ]);
});
