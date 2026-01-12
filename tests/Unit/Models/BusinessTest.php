<?php

declare(strict_types=1);

use App\Enums\Crm;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Group;
use App\Models\Application\Liability;
use App\Models\Application\Part;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MakesJsonApiRequests::class,
    InteractsWithTime::class,
);

it('identifies primary business', function (): void {
    /** @var \App\Models\Application\Business */
    $business = Business::factory()->primaryCompanyBusiness()->create();

    $this->assertTrue($business->isPrimaryBusiness());

    $this->assertTrue(
        Business::primaryBusiness()->firstWhere('id', $business->id)->is($business)
    );
});

it('identifies non primary business', function (): void {
    /** @var \App\Models\Application\Business */
    $business = Business::factory()->companyTrustee()->create();

    $this->assertFalse($business->isPrimaryBusiness());

    $this->assertNull(
        Business::primaryBusiness()->firstWhere('id', $business->id)
    );
});

it('externally identifies a business', function () {
    $business = Business::factory()
        ->for(Application::factory([
            'guid' => 'the-testing-guid',
        ]))
        ->make(['id' => 123098]);

    $this->assertSame('the-testing-guid-businesses-123098', $business->external_identifier);
});

it('identifies business directors', function () {
    $business = Business::factory()
        ->has(Part::factory()->director()->for(Person::factory([
            'first_name' => 'Quentin',
            'last_name' => 'Tarantino',
        ]), 'child'), 'childParts')
        ->has(Part::factory()->partner()->for(Person::factory([
            'first_name' => 'Daniella',
            'last_name' => 'Pick',
        ]), 'child'), 'childParts')
        ->create();

    tap($business->load('directors.child')->directors, function (Collection $directors) {
        $this->assertCount(1, $directors);
        $this->assertSame('Quentin Tarantino', $directors->first()->child->name());

        $this->assertFalse($directors->contains(function (Part $part) {
            return $part->child->name() === 'Daniella Pick';
        }));
    });
});

it('correctly sets abn number', function (string $abn) {
    $this->assertSame('89105230019', Business::factory()->create(['abn_number' => $abn])->abn_number);
})->with('abnProvider');

it('correctly sets acn number', function (string $acn) {
    $this->assertSame('105230019', Business::factory()->make(['acn_number' => $acn])->acn_number);
})->with('acnProvider');

it('handles setting invalid acn number based on length', function () {
    $this->assertNull(Business::factory()->make([
        'acn_number' => '12345678',
    ])->acn_number);
});

it('correctly sets previous abn', function (string $abn) {
    $this->assertSame('89105230019', Business::factory()->create(['previous_abn' => $abn])->previous_abn);
})->with('abnProvider');

it('formats existing abn records', function () {
    $business = Business::make()->setRawAttributes([
        'abn_number' => '89 105 230 019',
        'previous_abn' => ' 89 abc105 230def 019 ',
    ]);

    $this->assertSame('89105230019', $business->abn_number);
    $this->assertSame('89105230019', $business->previous_abn);
});

it('formats existing acn records', function () {
    $this->assertSame('105230019', Business::make()->setRawAttributes([
        'acn_number' => '105 230 019',
    ])->acn_number);
});

it('determines a business is a trust', function () {
    $this->assertTrue(Business::make([
        'kind_id' => (string) Kinds\Business::trust(),
    ])->isTrust());

    $this->assertFalse(Business::make([
        'kind_id' => (string) Kinds\Business::company(),
    ])->isTrust());
});

it('determines a business is an applicant', function () {
    $this->assertTrue(Business::make()->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isApplicant());

    $this->assertFalse(Business::make()->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::trustee(),
        ]),
    ]))->isApplicant());
});

it('determines a business is a trustee', function () {
    $this->assertTrue(Business::make()->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::trustee(),
        ]),
    ]))->isTrustee());

    $this->assertFalse(Business::make()->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isTrustee());
});

it('determines a business is a company', function () {
    $this->assertTrue(Business::make([
        'kind_id' => (string) Kinds\Business::company(),
    ])->isCompany());

    $this->assertFalse(Business::make([
        'kind_id' => (string) Kinds\Business::trust(),
    ])->isCompany());
});

it('determines a business is a company applicant', function () {
    $this->assertTrue(Business::make()->forceFill([
        'kind_id' => (string) Kinds\Business::company(),
    ])->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isCompanyApplicant());

    $this->assertFalse(Business::make()->forceFill([
        'kind_id' => (string) Kinds\Business::trust(),
    ])->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isCompanyApplicant());
});

it('determines a business is a trust applicant', function () {
    $this->assertTrue(Business::make()->forceFill([
        'kind_id' => (string) Kinds\Business::trust(),
    ])->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isTrustApplicant());

    $this->assertFalse(Business::make()->forceFill([
        'kind_id' => (string) Kinds\Business::company(),
    ])->setRelation('parentParts', collect([
        Part::make()->forceFill([
            'kind_id' => (string) Kinds\Part::applicant(),
        ]),
    ]))->isTrustApplicant());
});

it('resolves current address', function (): void {
    $this->freezeTime();

    $business = Business::factory()
        ->withAddress()
        ->withAddress()
        ->withAddress()
        ->create();

    $this->travelTo(Date::now()->addDay());

    $business->addresses()->save(
        $address = Address::factory()->make()
    );

    $this->travelTo(Date::now()->subDays(2));

    $business->addresses()->save(
        Address::factory()->make()
    );

    $this->assertInstanceOf(Address::class, $business->current_address);
    $this->assertEquals($address->id, $business->current_address->id);
});

it('resolves current address with no addresses', function (): void {
    $this->assertNull(Business::factory()->create()->current_address);
});

it('gets orphaned and attached businesses', function () {
    $attached = Business::factory()->primaryCompanyBusiness()->createMany(2);
    $orphans = Business::factory()->createMany(2);

    expect(Business::orphaned()->get()->pluck('id')->toArray())
        ->toHaveCount(2)
        ->toBe([
            $orphans[0]->id,
            $orphans[1]->id,
        ]);

    expect(Business::attached()->get()->pluck('id')->toArray())
        ->toHaveCount(2)
        ->toBe([
            $attached[0]->id,
            $attached[1]->id,
        ]);
});

it('gets the financial scorecard for a business', function () {
    $business = Business::factory()
        ->for(Application::factory())
        ->hasAttached(Calculator::factory())
        ->hasAttached(Calculator::factory()->financialScorecard())
        ->create();

    expect($business)
        ->calculators->count()->toBe(2)
        ->financialScorecard()->id->toBe($business->calculators->first->isFinancialScorecard()->id);
});

it('handles external link when no external reference is set', function () {
    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => Crm::MyCRM,
    ]));

    $business = Business::factory()->make([
        'external_reference' => null,
    ]);
    $business->setRelation('application', $application);

    expect($business->external_link)->toBeNull();
});

it('handles external link when no crm is set', function () {
    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => null,
    ]));

    $business = Business::factory()->make([
        'external_reference' => '1234567',
    ]);
    $business->setRelation('application', $application);

    expect($business->external_link)->toBeNull();
});

it('identifies correct external link for a business', function (?Crm $crm, array $config, ?string $expected) {
    config($config);

    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => $crm,
    ]));

    $business = Business::factory()->make([
        'external_reference' => '91827364',
    ]);
    $business->setRelation('application', $application);

    expect($business->external_link)->toBe($expected);
})->with([
    'MyCRM' => [
        'crm' => Crm::MyCRM,
        'config' => [
            'services.mycrm.nodifi.url' => 'https://mycrm.test',
            'services.mycrm.links.contact_entity' => '/nodifi/entity/{entityId}',
        ],
        'expected' => 'https://mycrm.test/nodifi/entity/91827364'],
    'Nodifi CRM' => [
        'crm' => Crm::NodifiCRM,
        'config' => [
            'services.salesforce.instances.nodificrm.base_url' => 'https://nodificrm.test',
            'services.salesforce.instances.nodificrm.links.contact_account' => '/r/Account/{accountId}',
        ],
        'expected' => 'https://nodificrm.test/r/Account/91827364'],
    'None set' => [
        'crm' => null,
        'config' => [],
        'expected' => null,
    ],
]);

it('resolves a display name', function (array $attributes, string $displayName) {
    expect(Business::factory()->make($attributes)->display_name)->toBe($displayName);
})->with([
    'nothing' => [
        'attributes' => [
            'id' => null,
            'business_legal_name' => null,
            'registered_business_name' => null,
        ],
        'displayName' => 'Business',
    ],
    'id' => [
        'attributes' => [
            'id' => '1234',
            'business_legal_name' => null,
            'registered_business_name' => null,
        ],
        'displayName' => 'Business 1234',
    ],
    'legal name' => [
        'attributes' => [
            'business_legal_name' => 'My Business Pty Ltd',
            'registered_business_name' => 'My Business',
        ],
        'displayName' => 'My Business Pty Ltd',
    ],
    'business name' => [
        'attributes' => [
            'business_legal_name' => null,
            'registered_business_name' => 'My Business',
        ],
        'displayName' => 'My Business',
    ],
]);

it('identifies whether a business has assets or liabilities', function () {
    expect(
        Business::factory()
            ->has(Asset::factory())
            ->create()
            ->hasAssetsOrLiabilities()
    )->toBeTrue();

    expect(
        Business::factory()
            ->has(Liability::factory())
            ->create()
            ->hasAssetsOrLiabilities()
    )->toBeTrue();

    expect(
        Business::factory()
            ->has(Asset::factory())
            ->has(Liability::factory())
            ->create()
            ->hasAssetsOrLiabilities()
    )->toBeTrue();

    expect(
        Business::factory()
            ->create()
            ->hasAssetsOrLiabilities()
    )->toBeFalse();
});

it('can play multiple roles on the part tree', function () {
    $business = Business::factory()
        ->primaryCompanyBusiness()
        ->create();

    $business->parentParts()->save(
        Part::factory()->create([
            'priority' => 1,
            'kind_id' => (string) PartKind::specialPurposeVehicle(),
        ])
    );

    expect($business->roles->toArray())
        ->toEqualCanonicalizing([Kinds\Part::applicant(), Kinds\Part::specialPurposeVehicle()]);
});

it('identifies an orphaned business', function () {
    $orphanedBusiness = Business::factory()->create();
    $attachedBusiness = Business::factory()->primaryCompanyBusiness()->create();

    expect($orphanedBusiness->isOrphan())->toBeTrue();
    expect($attachedBusiness->isOrphan())->toBeFalse();
});

dataset('abnProvider', function () {
    yield 'No spaces' => ['89105230019'];

    yield 'With spaces in between' => ['89 105 230 019'];

    yield 'With front spaces' => [' 89 105230019'];

    yield 'With back spaces' => ['89 105230 019 '];

    yield 'With non-numeric values' => [' ab89 cde 105 fg230 019hi j'];
});

dataset('acnProvider', function () {
    yield 'No spaces' => ['105230019'];

    yield 'With spaces in between' => ['105 230 019'];

    yield 'With front spaces' => [' 105230019'];

    yield 'With back spaces' => [' 105230 019 '];

    yield 'With non-numeric values' => [' cde 105 fg230 019hi j'];
});
