<?php

declare(strict_types=1);

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\AssetFormData;
use App\Enums\Kind;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\FinancialInstitution;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use Illuminate\Testing\TestResponse;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

it('updates an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'year' => '2022',
            'make' => 'Ford',
            'model' => 'Focus',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->year->toBe('2022')
                ->make->toBe('Ford')
                ->model->toBe('Focus')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('updates an asset with business assigned', function () {
    $application = Application::factory()->commercialPartnership()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->businesses()->saveMany([
        Business::factory()->create(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Business->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'year' => '2022',
            'make' => 'Ford',
            'model' => 'Focus',
            'assignedTo' => [
                $business1 = Business::factory()->for($application)->create()->id,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($business1) {
            expect($response)->toHaveDataStructure(AssetFormData::class);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->year->toBe('2022')
                ->make->toBe('Ford')
                ->model->toBe('Focus')
                ->assignedTo->toEqualCanonicalizing([
                    $business1,
                ]);
        });
});

it('validates an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create());

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => 'LALALA',
            'value' => -123.45,
            'financialInstitution' => 'MY BANK',
            'otherInstitution' => 'kajsdh flkajsh dflkasjhdf lkjahsdlkfjh aslkdhf ;kjqhefp;iouqhwe;kjadsnfnbaqshfe ;jasndf lkajhs df;ahsdfjhna s;ldkjfh;askljndfl;ashjdfep;iahjf;kjlasdh ;f jh;as hj fg;asdjhfg; asdjhg;sdj fg; jsd;f goi jsd;oifgj ;sdjfg ; asidjgt;oirsj gs;odi s gjr;woisdej rgt;poidsfjoi gjgsdklf',
            'description' => 'uasdhf aalsjkdh f;laksjdf; likajsf;poijas;dlkmfnqpnevuiopnadsp;ofgi j;adsifjg;adijfg;oisdjfg;knsdlknjglaidh;rfgihs;dfioj ghoisd jhfg;oiajd ;fgi js;difjg oidasj gdfklj gslkdhjfglksjdhfgklsjdh flgkjhsdlkfgjh lsdkh fglksdjhfg;adh;fghjs dlkjfhg; sdfhjkg; slkdasdfa',
            'assignedTo' => [
                Person::factory()->create()->id,
                Person::factory()->create()->id,
                Person::factory()->create()->id,
            ],
        ]
    )
        ->assertUnprocessable()
        ->assertValidationFields(
            'kind',
            'assignedToKind',
            'value',
            'financialInstitution',
            'otherInstitution',
            'description',
            'assignedTo',
            'assignedTo.0',
            'assignedTo.1',
            'assignedTo.2',
        );
});

it('updates an asset with a new liability', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => [
                'kind' => (string) Kinds\Liability::otherAssetLoan(),
                'description' => 'My bus has a loan.',
                'amountOwing' => '100.00',
                'amountFinanced' => '120.12',
                'creditLimit' => '2001.12',
                'financialInstitution' => (string) FinancialInstitution::CBA(),
                'otherInstitution' => 'Bank of James',
                'toBePaidOut' => true,
                'paymentAmount' => 12.12,
                'paymentFrequency' => (string) Frequency::weekly(),
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($asset, $person1, $person2) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(1);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->kind->toBe((string) Kinds\Liability::otherAssetLoan())
                ->description->toBe('My bus has a loan.')
                ->amountOwing->value->toBe('100.00')
                ->amountFinanced->value->toBe('120.12')
                ->creditLimit->value->toBe('2001.12')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of James')
                ->toBePaidOut->toBeTrue()
                ->paymentAmount->value->toBe('12.12')
                ->paymentFrequency->toBe((string) Frequency::weekly())
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('updates an asset with an existing liability', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    $liability = $asset->liabilities()->save(Liability::factory()->create());

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => [
                'kind' => (string) Kinds\Liability::otherAssetLoan(),
                'description' => 'My bus has a loan.',
                'amountOwing' => '100.00',
                'amountFinanced' => '120.12',
                'creditLimit' => '2001.12',
                'financialInstitution' => (string) FinancialInstitution::CBA(),
                'otherInstitution' => 'Bank of James',
                'toBePaidOut' => true,
                'paymentAmount' => 12.12,
                'paymentFrequency' => (string) Frequency::weekly(),
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2, $asset, $liability) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(1);
            expect($asset->liabilities->first()->id)->toBe($liability->id);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->kind->toBe((string) Kinds\Liability::otherAssetLoan())
                ->description->toBe('My bus has a loan.')
                ->amountOwing->value->toBe('100.00')
                ->amountFinanced->value->toBe('120.12')
                ->creditLimit->value->toBe('2001.12')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of James')
                ->toBePaidOut->toBeTrue()
                ->paymentAmount->value->toBe('12.12')
                ->paymentFrequency->toBe((string) Frequency::weekly())
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('updates an asset without changing an existing liability', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    $liability = $asset->liabilities()->save(Liability::factory()->create([
        'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
        'description_other' => 'My bus has a loan.',
        'amount_owing' => '100.00',
        'amount_financed' => '120.12',
        'credit_limit' => '2001.12',
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of James',
        'to_be_paid_out' => YesNo::Yes->value,
    ]));

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => [
                'kind' => (string) Kinds\Liability::otherAssetLoan(),
                'description' => 'My bus has a loan.',
                'amountOwing' => '100.00',
                'amountFinanced' => '120.12',
                'creditLimit' => '2001.12',
                'financialInstitution' => (string) FinancialInstitution::CBA(),
                'otherInstitution' => 'Bank of James',
                'toBePaidOut' => true,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2, $asset, $liability) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(1);
            expect($asset->liabilities->first()->id)->toBe($liability->id);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->kind->toBe((string) Kinds\Liability::otherAssetLoan())
                ->description->toBe('My bus has a loan.')
                ->amountOwing->value->toBe('100.00')
                ->amountFinanced->value->toBe('120.12')
                ->creditLimit->value->toBe('2001.12')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of James')
                ->toBePaidOut->toBeTrue()
                ->paymentAmount->toBeNull()
                ->paymentFrequency->toBeNull()
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('updates an asset and removes the liability if required', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::cashInBank(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Haydn',
        'asset_description' => 'There is some cash in this bank.',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    $asset->liabilities()->save(Liability::factory()->create([
        'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
        'description_other' => 'My bus has a loan.',
        'amount_owing' => '100.00',
        'amount_financed' => '120.12',
        'credit_limit' => '2001.12',
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of James',
        'to_be_paid_out' => YesNo::Yes->value,
    ]));

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => null,
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2, $asset) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(0);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))->toBeNull();
        });
});

it('updates an asset with an existing liability if provided', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $asset = $application->assets()->save(Asset::factory()->create([
        'kind_id' => (string) Kinds\Asset::bus(),
        'asset_value' => 123.45,
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of Ruben',
    ]));

    $asset->people()->saveMany([
        Person::factory()->create(),
        Person::factory()->create(),
    ]);

    $application->liabilities()->save($orphanLiability = Liability::factory()->create([
        'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
        'description_other' => 'My bus has a loan.',
        'amount_owing' => '100.00',
        'amount_financed' => '120.12',
        'credit_limit' => '2001.12',
        'financial_institution' => (string) FinancialInstitution::CBA(),
        'other_institution' => 'Bank of James',
        'to_be_paid_out' => YesNo::Yes->value,
    ]));
    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => $asset->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => [
                'id' => $orphanLiability->id,
                'kind' => (string) Kinds\Liability::otherAssetLoan(),
                'description' => 'My bus has a loan.',
                'amountOwing' => '100.00',
                'amountFinanced' => '120.12',
                'creditLimit' => '2001.12',
                'financialInstitution' => (string) FinancialInstitution::CBA(),
                'otherInstitution' => 'Bank of James',
                'toBePaidOut' => true,
            ],
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2, $asset, $orphanLiability) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(1);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->id->toBe($orphanLiability->id)
                ->kind->toBe((string) Kinds\Liability::otherAssetLoan())
                ->description->toBe('My bus has a loan.')
                ->amountOwing->value->toBe('100.00')
                ->amountFinanced->value->toBe('120.12')
                ->creditLimit->value->toBe('2001.12')
                ->financialInstitution->toBe((string) FinancialInstitution::CBA())
                ->otherInstitution->toBe('Bank of James')
                ->toBePaidOut->toBeTrue()
                ->paymentAmount->toBeNull()
                ->paymentFrequency->toBeNull()
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);
        });
});

it('prevents creating unmapped liabilities or expense if removed from an asset', function () {
    $application = Application::factory()->create([
        'owner_user_id' => $actor = $this->resolveActor('user'),
    ]);

    $financialObject = FinancialObject::empty()
        ->addAsset(Asset::factory()->create([
            'kind_id' => (string) Kinds\Asset::bus(),
            'asset_value' => 49993.45,
            'financial_institution' => (string) FinancialInstitution::CBA(),
        ]))
        ->addLiability(
            liability: $assetLoan = Liability::factory()->create([
                'kind_id' => (string) Kinds\Liability::otherAssetLoan(),
                'description_other' => 'My bus has a loan.',
                'amount_owing' => '100.00',
                'amount_financed' => '120.12',
                'credit_limit' => '2001.12',
                'financial_institution' => (string) FinancialInstitution::CBA(),
                'to_be_paid_out' => YesNo::Yes->value,
            ]),
            attachedExpense: $loanExpense = Expense::factory()->create([
                'kind_id' => (string) Kinds\Expense::otherAssetLoan(),
            ])
        )
        ->attachApplication($application)
        ->attachParties([
            Person::factory()->create(),
            Person::factory()->create(),
        ]);

    Passport::actingAs($actor);

    patchJson(
        uri: route('api.v2.applications.forms.assets-liabilities.assets.update', [
            'application' => $application->guid,
            'asset' => ($asset = $financialObject->asset)->id,
        ]),
        data: [
            'kind' => (string) Kinds\Asset::bus(),
            'assignedToKind' => Kind::Person->value,
            'value' => 678.90,
            'financialInstitution' => (string) FinancialInstitution::other(),
            'otherInstitution' => 'Bank of Morgo',
            'description' => 'Foo bar baz',
            'assignedTo' => [
                $person1 = Person::factory()->for($application)->create()->id,
                $person2 = Person::factory()->for($application)->create()->id,
            ],
            'liability' => null,
        ]
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($person1, $person2, $asset, $assetLoan, $loanExpense) {
            expect($response)->toHaveDataStructure(AssetFormData::class);
            expect($asset->refresh()->liabilities)->toHaveCount(0);

            expect($response->json())
                ->kind->toBe((string) Kinds\Asset::bus())
                ->value->value->toBe('678.90')
                ->financialInstitution->toBe((string) FinancialInstitution::other())
                ->otherInstitution->toBe('Bank of Morgo')
                ->description->toBe('Foo bar baz')
                ->assignedTo->toEqualCanonicalizing([
                    $person1,
                    $person2,
                ]);

            expect($response->json('liability'))
                ->toBeNull();

            expect($assetLoan->fresh())->toBeNull();

            expect($loanExpense->fresh())->toBeNull();
        });
});
