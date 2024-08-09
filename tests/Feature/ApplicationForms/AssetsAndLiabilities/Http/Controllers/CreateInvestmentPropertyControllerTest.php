<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\Nodifi\Enum\Values\State;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->application = Application::factory()->create([
        'owner_user_id' => $this->actor = $this->resolveActor('user'),
    ]);

    $this->application->people()->saveMany([
        $this->primaryPerson = Person::factory()->applicant()->create(),
        $this->secondaryPerson = Person::factory()->nonPrimaryApplicant()->create(),
    ]);

    Passport::actingAs($this->actor);
});

it('saves asset details', function () {
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'value' => '123.45',
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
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
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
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
        ->assertCreated()
        ->assertJson([
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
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
        ]);
});

it('saves multiple liabilities', function () {
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [
                [
                    'kind' => (string) Kinds\Liability::mortgageInvestment(),
                    'amountOwing' => '200000',
                    'amountFinanced' => '220000',
                    'financialInstitution' => (string) FinancialInstitution::other(),
                    'otherInstitution' => 'Bank of James',
                    'toBePaidOut' => true,
                    'paymentAmount' => '1800.50',
                    'paymentFrequency' => (string) Frequency::monthly(),
                ],
                [
                    'kind' => (string) Kinds\Liability::lineOfCreditSecured(),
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
        ]
    )
        ->assertCreated()
        ->assertJson([
            'income' => null,
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'liabilities' => [
                [
                    'kind' => (string) Kinds\Liability::mortgageInvestment(),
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
                    'kind' => (string) Kinds\Liability::lineOfCreditSecured(),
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
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '400.00',
                'split' => [
                    'primary' => [
                        'percentage' => 40,
                    ],
                ],
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => [
                    'value' => '400.00',
                ],
                'split' => [
                    'splitRentalIncome' => true,
                    'primaryPerson' => [
                        'percentage' => 40,
                        'amount' => [
                            'value' => '160.00',
                        ],
                    ],
                    'secondaryPerson' => [
                        'percentage' => 60,
                    ],
                ],
            ],
        ]);
});

it('saves income data when creating an income for the property', function () {
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
                $this->secondaryPerson->id,
            ],
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '400.00',
                'split' => [
                    'primary' => [
                        'percentage' => 40,
                    ],
                ],
            ],
        ]
    )
        ->assertCreated();

    expect(Income::count())->toBeOne();
    expect(Income::first())
        ->kind_id->toBe((string) Kinds\Income::rentalIncome())
        ->income_situation->toBe((string) IncomeSituation::current());
});

it('saves an income to the primary person', function () {
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->primaryPerson->id,
            ],
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '400.00',
                'split' => [
                    'primary' => [
                        'percentage' => 40,
                    ],
                ],
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
            'income' => [
                'split' => [
                    'splitRentalIncome' => false,
                    'primaryPerson' => [
                        'percentage' => 100,
                        'amount' => [
                            'value' => '400.00',
                        ],
                    ],
                    'secondaryPerson' => [
                        'percentage' => 0,
                    ],
                ],
            ],
        ]);
});

it('saves an income to the secondary person', function () {
    postJson(
        uri: route('api.v2.applications.forms.assets-liabilities.investment-properties.store', [
            'application' => $this->application->guid,
        ]),
        data: [
            'liabilities' => [],
            'assignedTo' => [
                $this->secondaryPerson->id,
            ],
            'income' => [
                'start' => '2020-01-01',
                'frequency' => (string) Frequency::weekly(),
                'amount' => '400.00',
                'split' => [
                    'primary' => [
                        'percentage' => 40,
                    ],
                ],
            ],
        ]
    )
        ->assertCreated()
        ->assertJson([
            'income' => [
                'split' => [
                    'splitRentalIncome' => false,
                    'primaryPerson' => [
                        'percentage' => 0,
                        'amount' => [
                            'value' => '0.00',
                        ],
                    ],
                    'secondaryPerson' => [
                        'percentage' => 100,
                        'amount' => [
                            'value' => '400.00',
                        ],
                    ],
                ],
            ],
        ]);
});
