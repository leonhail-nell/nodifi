<?php

declare(strict_types=1);

use App\Actions\Applications\CommitToTerm;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Enums\Applications\BankruptcyClaimed;
use App\Enums\Applications\BankruptcyStatus;
use App\Enums\AuState;
use App\Enums\Crm;
use App\Enums\Person\Title;
use App\Enums\TermSlug;
use App\Enums\YesNo;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Calculator;
use App\Models\Application\Commitment;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Employment;
use App\Models\Application\Group;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Part as PartModel;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Models\Application\Term;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\IncomeSituation;
use App\User;
use Carbon\CarbonInterval;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    InteractsWithTime::class,
);

it('identifies the primary applicant', function (): void {
    /** @var \App\Models\Application\Application $application */
    $application = Application::factory()->create();

    $kind = Kind::make()->forceFill(['id' => (string) Kinds\Part::applicant()]);

    $primary = tap($application->people()->create(['first_name' => 'John']), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 1]);
        $part->kind()->associate($kind)->save();
    });

    tap($application->people()->create(['last_name' => 'Jane']), function (Person $person) use ($kind) {
        /** @var \App\Models\Application\Part $part */
        $part = $person->parentParts()->create(['priority' => 2]);
        $part->kind()->associate($kind)->save();
    });

    tap($application->people()->primaryApplicant()->first(), function (Person $person) use ($primary) {
        $this->assertTrue($primary->is($person));
        $this->assertTrue($person->isPrimaryApplicant());
    });
});

it('identifies the current occupancy', function (): void {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create();

    /** @var \App\Models\Application\Occupancy */
    $occupancy = Occupancy::factory()->current()->create();

    $person->occupancies()->save($occupancy);

    $this->assertTrue($person->current_occupancy->is($occupancy));
});

it('identifies the previous occupancy', function (): void {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create();

    Occupancy::factory()->current()->create();

    /** @var \App\Models\Application\Occupancy */
    $occupancy = Occupancy::factory()->previous()->create();

    $person->occupancies()->save($occupancy);

    $this->assertTrue($person->previous_occupancy->is($occupancy));
});

it('identifies the correct previous occupancy', function (): void {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create();

    Occupancy::factory()->current()->create();

    /** @var \App\Models\Application\Occupancy */
    $occupancy = Occupancy::factory()->previous()->create([
        'start_date' => '2021-10-28',
        'end_date' => '2022-11-28',
    ]);

    /** @var \App\Models\Application\Occupancy */
    $other = Occupancy::factory()->previous()->create([
        'start_date' => '2018-10-28',
        'end_date' => '2021-10-27',
    ]);

    $person->occupancies()->save($occupancy);
    $person->occupancies()->save($other);

    $this->assertTrue($person->previous_occupancy->is($occupancy));
});

it('identifies a primary person as an applicant', function (): void {
    $this->assertTrue(
        Person::factory()->primaryPerson()->applicant()->create()->isApplicant()
    );

    $this->assertTrue(
        Person::factory()->secondaryPerson()->applicant()->create()->isApplicant()
    );

    $this->assertFalse(
        Person::factory()->director()->create()->isApplicant()
    );
});

it('determines a person has a drivers licence', function (): void {
    $this->assertTrue(
        Person::factory()->withDriversLicence()->create()->hasDriversLicence()
    );

    $this->assertFalse(
        Person::factory()->withoutDriversLicence()->create()->hasDriversLicence()
    );
});

it('determines a person has a medicare card', function (): void {
    $this->assertTrue(
        Person::factory()->withMedicare()->create()->hasMedicare()
    );

    $this->assertFalse(
        Person::factory()->withoutMedicare()->create()->hasMedicare()
    );
});

it('determines a person has a passport', function (): void {
    $this->assertTrue(
        Person::factory()->withPassport()->create()->hasPassport()
    );

    $this->assertFalse(
        Person::factory()->withoutPassport()->create()->hasPassport()
    );
});

it('determines a person has a proof of age card', function (): void {
    expect(Person::factory()->create([
        'proof_of_age_card_number' => '123456',
        'proof_of_age_card_state' => AuState::SA,
    ])->hasProofOfAge())->toBeTrue();

    expect(Person::factory()->create([
        'proof_of_age_card_number' => null,
        'proof_of_age_card_state' => null,
    ])->hasProofOfAge())->toBeFalse();
});

it('identifies if its primary applicant', function (): void {
    $this->assertTrue(
        Person::factory()->applicant()->create()->isPrimaryApplicant()
    );

    $this->assertFalse(
        Person::factory()->director()->create()->isPrimaryApplicant()
    );
});

it('identifies if its non primary applicant', function (): void {
    $this->assertTrue(
        Person::factory()->nonPrimaryApplicant()->create()->isNonPrimaryApplicant()
    );

    $this->assertFalse(
        Person::factory()->applicant()->create()->isNonPrimaryApplicant()
    );

    $this->assertFalse(
        Person::factory()->director()->create()->isNonPrimaryApplicant()
    );
});

it('identifies if its non borrower', function (): void {
    $this->assertTrue(
        Person::factory()->nonBorrowingSpouse()->create()->isNonBorrower()
    );

    $this->assertFalse(
        Person::factory()->applicant()->create()->isNonBorrower()
    );
});

it('identifies if its borrower and no parent parts', function (): void {
    $this->assertFalse(
        Person::factory()->create()->isBorrower()
    );

    $this->assertTrue(
        Person::factory()->applicant()->create()->isBorrower()
    );
});

it('identifies applicant type false when part kind is null', function (string $assertion): void {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create();
    $person->parentParts()->save(
        PartModel::factory()->make([
            'kind_id' => null,
        ])
    );

    $this->assertNull($person->parentParts()->first()->kind_id);

    $this->assertFalse($person->{$assertion}());
})->with('applicantTypeProvider');

it('identifies person name', function (?string $firstName, ?string $lastName, ?string $name) {
    $this->assertSame(
        $name,
        Person::make(['first_name' => $firstName, 'last_name' => $lastName])->name()
    );
})->with('personNameProvider');

it('identifies person full name', function (?string $firstName, ?string $middleName, ?string $lastName, ?string $fullname) {
    $this->assertSame(
        $fullname,
        Person::make(['first_name' => $firstName, 'middle_name' => $middleName, 'last_name' => $lastName])->fullname()
    );
})->with('personFullNameProvider');

it('identifies person with other citizenship', function () {
    $this->assertFalse(Person::factory()->make()->hasOtherCitizenship());
    $this->assertFalse(Person::factory()->make([
        'primary_country_of_citizenship' => null,
    ])->hasOtherCitizenship());
    $this->assertFalse(Person::factory()->make([
        'primary_country_of_citizenship' => '    ',
    ])->hasOtherCitizenship());

    $this->assertTrue(Person::factory()->otherCitizenship()->make()->hasOtherCitizenship());
});

it('identifies person title', function (array $person, Title $title) {
    $this->assertSame(Person::make($person)->title, $title->name);
})->with('personTitleProvider');

it('identifies a privacy disclosure', function () {
    $person = Person::factory()->create();

    [$current] = $person->privacyDisclosures()->saveMany([
        PrivacyDisclosure::factory()->current()->make(['person_id' => $person->id]),
        PrivacyDisclosure::factory()->expired()->make(['person_id' => $person->id]),
    ]);

    $this->assertTrue($person->privacyDisclosure->is($current));
});

it('identifies correct privacy disclosure', function () {
    $person = Person::factory()->create();

    [$correct, $incorrect] = $person->privacyDisclosures()->saveMany([
        PrivacyDisclosure::factory()->current()->make([
            'created_at' => Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS)->addDay(),
        ]),
        PrivacyDisclosure::factory()->make([
            'created_at' => Date::today()->subDays(PrivacyDisclosure::EXPIRATION_DAYS),
        ]),
    ]);

    $this->assertTrue($person->privacyDisclosure->is($correct));
});

it('identifies no current privacy disclosure', function () {
    $this->assertNull(
        Person::factory()->has(PrivacyDisclosure::factory(4)->expired())->create()->privacyDisclosure
    );
});

it('identifies an orphaned person', function () {
    $person1 = Person::factory()->create();
    $person2 = Person::factory()->director()->create();

    $this->assertTrue($person1->isOrphan());
    $this->assertFalse($person2->isOrphan());
});

it('voids current privacy disclosure if details change', function (array $changes) {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->has(PrivacyDisclosure::factory()->current())->create();

    $person->update($changes);

    $this->assertTrue($person->privacyDisclosure()->doesntExist());
})->with('willVoidProvider');

it('will not void privacy disclosure if other details change', function () {
    $person = Person::factory()->has(PrivacyDisclosure::factory()->current())->create();

    $person->update([
        'date_of_birth' => '1970-01-01',
    ]);

    $this->assertTrue($person->privacyDisclosure()->exists());
});

it('identifies current income', function () {
    $person = Person::factory()->create();
    [, $current] = $person->incomes()->saveMany([
        Income::factory()->previousPaygEmployment()->make([
            'employer_name' => 'My Previous Employer',
        ]),
        Income::factory()->currentPaygEmployment()->make([
            'employer_name' => 'My Current Employer',
        ]),
    ]);

    $this->assertTrue($person->currentIncome()->is($current));
});

it('identifies oldest current income as current', function () {
    $person = Person::factory()->create();
    [$current] = $person->incomes()->saveMany([
        Income::factory()->currentPaygEmployment()->make([
            'employer_name' => 'My Oldest Current Employer',
            'created_at' => Date::now()->subYear(1),
        ]),
        Income::factory()->currentPaygEmployment()->make([
            'employer_name' => 'My Current Employer',
            'created_at' => Date::now()->subMonths(6),
        ]),
    ]);

    $this->assertTrue($person->currentIncome()->is($current));
});

it('identifies oldest current income as current when specifying kind', function () {
    $person = Person::factory()->create();
    [$payg, $selfEmployed] = $person->incomes()->saveMany([
        Income::factory()->currentPaygEmployment()->make([
            'kind_id' => (string) Kinds\Income::PAYGEmployment(),
            'employer_name' => 'My Oldest Current Employer',
            'created_at' => Date::now()->subYear(1),
        ]),
        Income::factory()->currentPaygEmployment()->make([
            'kind_id' => (string) Kinds\Income::selfEmployed(),
            'employer_name' => 'My Current Employer',
            'created_at' => Date::now()->subYear(1),
        ]),
    ]);

    $this->assertTrue($person->currentIncome(Kinds\Income::PAYGEmployment())->is($payg));
    $this->assertTrue($person->currentIncome(Kinds\Income::selfEmployed())->is($selfEmployed));
});

it('identifies person has assets or liabilities', function () {
    $this->assertTrue(
        Person::factory()->has(Asset::factory())->create()->hasAssetsOrLiabilities()
    );

    $this->assertTrue(
        Person::factory()->has(Liability::factory())->create()->hasAssetsOrLiabilities()
    );

    $this->assertFalse(
        Person::factory()->create()->hasAssetsOrLiabilities()
    );
});

it('identifies person owns property', function (callable $kind) {
    $this->assertTrue(
        Person::factory()->has(Asset::factory([
            'kind_id' => (string) $kind(),
        ]))->create()->ownsProperty()
    );
})->with('propertyOwnershipProvider');

it('identifies a person does not own property', function () {
    $this->assertFalse(
        Person::factory()->create()->ownsProperty()
    );

    $this->assertFalse(
        Person::factory()->has(Asset::factory()->personalAccount())->create()->ownsProperty()
    );
});

it('identifies a persons employment', function () {
    /** @var \App\Models\Application\Person */
    $person = Person::factory()->create();

    $person->incomes()->saveMany([
        $payg = Income::factory()->currentPaygEmployment()->create(),
        $self = Income::factory()->currentSelfEmployed()->create(),
        Income::factory()->rental()->current()->create(),
        Income::factory()->centrelink()->current()->create(),
    ]);

    $this->assertSame(4, $person->incomes()->count());

    $this->assertSame(2, $person->employments()->whereIn('id', [$payg->id, $self->id])->count());
    $this->assertSame(0, $person->employments()->whereNotIn('id', [$payg->id, $self->id])->count());
});

it('resolves current address', function (): void {
    $this->freezeTime();

    $person = Person::factory()
        ->withPreviousOccupancy()
        ->withPreviousOccupancy()
        ->withCurrentOccupancy()
        ->withCurrentOccupancy()
        ->create();

    $this->travelTo(Date::now()->addDay());

    $address = Address::factory()->create();
    $occupancy = Occupancy::factory()->current()->create();
    $occupancy->address()->associate($address);
    $person->occupancies()->save($occupancy);

    $this->travelTo(Date::now()->subDays(2));

    $occupancy = Occupancy::factory()->current()->create();
    $occupancy->address()->associate(Address::factory()->create());
    $person->occupancies()->save($occupancy);

    $this->assertInstanceOf(Address::class, $person->current_address);
    $this->assertEquals($address->id, $person->current_address->id);
});

it('resolves current address with no occupancies', function (): void {
    $this->assertNull(Person::factory()->create()->current_address);
});

it('resolves current address with no address', function (): void {
    $person = Person::factory()->create();
    $person->occupancies()->save(Occupancy::factory()->current()->make());
    $this->assertNull($person->current_address);
});

it('resolves current address no current occupancies', function (): void {
    $this->assertNull(Person::factory()->withPreviousOccupancy()->create()->current_address);
});

it('identifies three years employment', function (
    string $currentStartDate,
    string $previousStartDate,
    string $endDate,
    bool $expected,
): void {
    Date::setTestNow('2023-10-26');
    $person = Person::factory()->create();
    $person->incomes()->saveMany([
        Income::factory()->currentPaygEmployment()->make([
            'start_date' => $currentStartDate,
        ]),
        Income::factory()->previousPaygEmployment()->make([
            'start_date' => $previousStartDate,
            'end_date' => $endDate,
        ]),
    ]);

    $this->assertSame($expected, $person->hasThreeYearsEmployment());
})->with('employmentDateProvider');

it('gets bankruptcy attributes', function ($data, $expectedClaimed, $expectedPart9) {
    $person = Person::factory()->make($data);

    expect($person->bankruptcy_claimed)->toBe($expectedClaimed);
    expect($person->bankruptcy_is_part_9)->toBe($expectedPart9);
})->with('bankruptcyAttributesProvider');

it('gets orphaned people', function () {
    Person::factory()->director()->createMany(4);
    $orphans = Person::factory()->createMany(2);

    expect(Person::orphaned()->get()->pluck('id')->toArray())
        ->toHaveCount(2)
        ->toBe([
            $orphans[0]->id,
            $orphans[1]->id,
        ]);
});

it('resolves a display name', function (array $attributes, string $displayName) {
    expect(Person::factory()->make($attributes)->display_name)->toBe($displayName);
})->with([
    'nothing' => [
        'attributes' => [
            'id' => null,
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
        ],
        'displayName' => 'Person',
    ],
    'id' => [
        'attributes' => [
            'id' => '1234',
            'first_name' => null,
            'middle_name' => null,
            'last_name' => null,
        ],
        'displayName' => 'Person 1234',
    ],
    'full name' => [
        'attributes' => [
            'first_name' => 'Scooby',
            'middle_name' => 'Dooby',
            'last_name' => 'Doo',
        ],
        'displayName' => 'Scooby Dooby Doo',
    ],
]);

it('returns ', function (array $attributes, bool $expected) {
    expect(Person::factory()->make($attributes)->hasPersonalDetails())->toBe($expected);
})->with([
    'no first name' => [
        'attributes' => [
            'first_name' => null,
            'last_name' => 'Smith',
            'mobile_phone' => '0411111111',
            'email' => 'test@smith.com',
        ],
        'expected' => false,
    ],
    'no last name' => [
        'attributes' => [
            'first_name' => 'John',
            'last_name' => null,
            'mobile_phone' => '0411111111',
            'email' => 'test@smith.com',
        ],
        'expected' => false,
    ],
    'no mobile number' => [
        'attributes' => [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'mobile_phone' => null,
            'email' => 'test@smith.com',
        ],
        'expected' => false,
    ],
    'no email' => [
        'attributes' => [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'mobile_phone' => '0411111111',
            'email' => null,
        ],
        'expected' => false,
    ],
    'all details' => [
        'attributes' => [
            'first_name' => 'John',
            'last_name' => 'Smith',
            'mobile_phone' => '0411111111',
            'email' => 'test@smith.com',
        ],
        'expected' => true,
    ],
]);

it('determines if a person is an adult', function (string $birthDate, bool $expectedIsAdult) {
    Date::setTestNow('2023-06-15');

    $person = Person::factory()->make([
        'date_of_birth' => $birthDate,
    ]);

    expect($person->isAdult())->toBe($expectedIsAdult);
})->with([
    'day before 18th birthday' => ['2005-06-16', false],
    'day of 18th birthday' => ['2005-06-15', true],
    'day after 18th birthday' => ['2005-06-14', true],
    'clearly adult' => ['1990-01-01', true],
    'clearly minor' => ['2010-01-01', false],
]);

it('handles null date of birth for adult check', function () {
    $person = Person::factory()->make([
        'date_of_birth' => null,
    ]);

    expect($person->isAdult())->toBeFalse();
});

it('computes total employment history', function (array $employments, CarbonInterval $expected) {
    Date::setTestNow('2020-01-01');

    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create();

    $person->employments()->saveMany($employments);

    expect($person->total_employment_history->equalTo($expected))->toBeTrue();
})->with([
    'Current' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2015-01-01',
            ]),
        ],
        CarbonInterval::years(5),
    ],
    'Current and previous' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2015-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2010-01-01',
                'end_date' => '2017-01-01',
            ]),
        ],
        CarbonInterval::years(10),
    ],
    'Current and multiple previous' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2015-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2010-01-01',
                'end_date' => '2017-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2005-01-01',
                'end_date' => '2007-01-01',
            ]),
        ],
        CarbonInterval::years(10),
    ],
    'Multiple current' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2015-01-01',
            ]),
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2010-01-01',
            ]),
        ],
        CarbonInterval::years(10),
    ],
    'Multiple previous' => [
        fn () => [
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2010-01-01',
                'end_date' => '2017-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2005-01-01',
                'end_date' => '2007-01-01',
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Multiple dates separated by a single day previous' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2010-01-01',
                'end_date' => null,
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2005-01-02',
                'end_date' => '2012-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2003-01-02',
                'end_date' => '2005-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2002-01-02',
                'end_date' => '2003-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2000-01-01',
                'end_date' => '2003-01-01',
            ]),
        ],
        CarbonInterval::years(20),
    ],
    'excludes a gap in previous if it exists' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2010-01-02',
                'end_date' => null,
            ]),

            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2009-01-01',
                'end_date' => '2010-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2005-01-01',
                'end_date' => '2008-12-30',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2002-01-02',
                'end_date' => '2005-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2000-01-01',
                'end_date' => '2002-01-01',
            ]),
        ],
        CarbonInterval::years(11),
    ],
    'will just ignore null start_date values if present' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => '2010-01-02',
                'end_date' => null,
            ]),

            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2009-01-01',
                'end_date' => '2010-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2005-01-01',
                'end_date' => '2008-12-31',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => null,
                'end_date' => '2007-01-01',
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2006-01-01',
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(15),
    ],
    'Null start dates' => [
        fn () => [
            Employment::factory()->paygEmployment()->current()->create([
                'start_date' => null,
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => null,
                'end_date' => '2007-01-01',
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Null end dates' => [
        fn () => [
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2015-01-01',
                'end_date' => null,
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2010-01-01',
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Null dates' => [
        fn () => [
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => null,
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Previous before current' => [
        fn () => [
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2015-01-01',
                'end_date' => null,
            ]),
            Employment::factory()->paygEmployment()->previous()->create([
                'start_date' => '2010-01-01',
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'No Employments' => [
        fn () => [],
        CarbonInterval::years(0),
    ],
]);

it('computes total occupancy duration', function (callable $occupancies, CarbonInterval $expected) {
    Date::setTestNow('2024-06-25');

    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create();

    $person->occupancies()->saveMany($occupancies());

    expect($person->total_occupancy_duration->equalTo($expected))->toBeTrue();
})->with([
    'Current' => [
        fn () => [
            Occupancy::factory()->current()->create([
                'start_date' => '2020-06-25',
            ]),
        ],
        CarbonInterval::years(4),
    ],
    'Current and previous' => [
        fn () => [
            Occupancy::factory()->current()->create([
                'start_date' => '2020-06-25',
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => '2014-06-25',
                'end_date' => '2020-06-24',
            ]),
        ],
        CarbonInterval::years(10),
    ],
    'Current and multiple previous' => [
        fn () => [
            Occupancy::factory()->current()->create([
                'start_date' => '2020-06-25',
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => '2014-06-25',
                'end_date' => '2020-06-24',
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => '2009-06-25',
                'end_date' => '2014-06-24',
            ]),
        ],
        CarbonInterval::years(15),
    ],
    'Multiple current' => [
        fn () => [
            Occupancy::factory()->current()->create([
                'start_date' => '2020-06-25',
            ]),
            Occupancy::factory()->current()->create([
                'start_date' => '2014-06-25',
            ]),
        ],
        CarbonInterval::years(10),
    ],
    'Multiple previous' => [
        fn () => [
            Occupancy::factory()->previous()->create([
                'start_date' => '2020-06-25',
                'end_date' => '2023-06-25',
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => '2014-06-25',
                'end_date' => '2020-06-24',
            ]),
        ],
        CarbonInterval::years(9),
    ],
    'Null start dates' => [
        fn () => [
            Occupancy::factory()->current()->create([
                'start_date' => null,
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => null,
                'end_date' => '2020-06-24',
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Null end dates' => [
        fn () => [
            Occupancy::factory()->previous()->create([
                'start_date' => '2020-06-25',
                'end_date' => null,
            ]),
            Occupancy::factory()->previous()->create([
                'start_date' => '2014-06-25',
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'Null dates' => [
        fn () => [
            Occupancy::factory()->previous()->create([
                'start_date' => null,
                'end_date' => null,
            ]),
        ],
        CarbonInterval::years(0),
    ],
    'No Occupancies' => [
        fn () => [],
        CarbonInterval::years(0),
    ],
]);

it('computes total monthly income', function () {
    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create();

    $person->incomes()->saveMany([
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => null,
            'net_standard_pay' => 3000.00,
            'income_period' => Frequency::weekly()->value,
            'overtime_pay_monthly_net' => 1000.00,
            'bonus_monthly_net' => 1000.00,
            'commission_monthly_net' => 1000.00,
            'work_allowance_net_monthly' => 1000.00,
        ]),
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => null,
            'net_standard_pay' => 3000.00,
            'income_period' => Frequency::monthly()->value,
            'overtime_pay_monthly_net' => 1000.00,
            'bonus_monthly_net' => 1000.00,
            'commission_monthly_net' => 1000.00,
            'work_allowance_net_monthly' => 1000.00,
        ]),
        Income::factory()->currentPaygEmployment()->create([
            'net_monthly_amount' => null,
            'net_standard_pay' => null,
            'income_period' => null,
            'overtime_pay_monthly_net' => null,
            'bonus_monthly_net' => null,
            'commission_monthly_net' => null,
            'work_allowance_net_monthly' => null,
        ]),
        Income::factory()->previousPaygEmployment()->create([
            'net_monthly_amount' => null,
            'net_standard_pay' => 1000.00,
            'income_period' => Frequency::weekly()->value,
            'overtime_pay_monthly_net' => 1000.00,
            'bonus_monthly_net' => 1000.00,
            'commission_monthly_net' => 1000.00,
            'work_allowance_net_monthly' => 1000.00,
        ]),
    ]);

    expect($person->total_monthly_income->toDecimal())->toBe('24000.00');
});

it('checks if the person is secondary', function () {
    $secondaryPersonNbs = Person::factory()->nonBorrowingSpouse()->create();
    $secondaryPersonApplicant = Person::factory()->nonPrimaryApplicant()->create();
    $primaryPerson = Person::factory()->primaryPerson()->create();

    expect($secondaryPersonNbs->isSecondaryPerson())->toBeTrue();
    expect($secondaryPersonApplicant->isSecondaryPerson())->toBeTrue();
    expect($primaryPerson->isSecondaryPerson())->toBeFalse();
});

it('checks if the person is married', function () {
    $personMarried = Person::factory()->create([
        'marital_status' => 'Married',
    ]);
    $personDeFacto = Person::factory()->create([
        'marital_status' => 'DeFacto',
    ]);
    $personSingle = Person::factory()->create([
        'marital_status' => 'Single',
    ]);
    $personWidowed = Person::factory()->create([
        'marital_status' => 'Widowed',
    ]);

    expect($personMarried->isMarried())->toBeTrue();
    expect($personDeFacto->isMarried())->toBeTrue();
    expect($personSingle->isMarried())->toBeFalse();
    expect($personWidowed->isMarried())->toBeFalse();
});

it('handles external link when no external reference is set', function () {
    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => Crm::MyCRM,
    ]));

    $person = Person::factory()->make([
        'external_reference' => null,
    ]);
    $person->setRelation('application', $application);

    expect($person->external_link)->toBeNull();
});

it('handles external link when no crm is set', function () {
    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => null,
    ]));

    $person = Person::factory()->make([
        'external_reference' => '1234567',
    ]);
    $person->setRelation('application', $application);

    expect($person->external_link)->toBeNull();
});

it('identifies correct external link for a person', function (?Crm $crm, array $config, ?string $expected) {
    config($config);

    $application = Application::factory()->make();
    $application->setRelation('group', Group::factory()->make()->forceFill([
        'crm' => $crm,
    ]));

    $person = Person::factory()->make([
        'external_reference' => '1234567',
    ]);
    $person->setRelation('application', $application);

    expect($person->external_link)->toBe($expected);
})->with([
    'MyCRM' => [
        'crm' => Crm::MyCRM,
        'config' => [
            'services.mycrm.nodifi.url' => 'https://mycrm.test',
            'services.mycrm.links.contact_person' => '/nodifi/person/{personId}',
        ],
        'expected' => 'https://mycrm.test/nodifi/person/1234567',
    ],
    'Nodifi CRM' => [
        'crm' => Crm::NodifiCRM,
        'config' => [
            'services.salesforce.instances.nodificrm.base_url' => 'https://nodificrm.test',
            'services.salesforce.instances.nodificrm.links.contact_person' => '/r/Person/{personId}',
        ],
        'expected' => 'https://nodificrm.test/r/Person/1234567',
    ],
    'None set' => [
        'crm' => null,
        'config' => [],
        'expected' => null,
    ],
]);

it('gets the financial scorecard for a person', function () {
    $person = Person::factory()
        ->for(Application::factory())
        ->hasAttached(Calculator::factory())
        ->hasAttached(Calculator::factory()->financialScorecard())
        ->create();

    expect($person)
        ->calculators->count()->toBe(2)
        ->financialScorecard()->id->toBe($person->calculators->first->isFinancialScorecard()->id);
});

dataset('personTitleProvider', function () {
    yield 'Male - Unmarried' => [
        [
            'gender' => 'Male',
        ],
        Title::Mr,
    ];

    yield 'Male - Married' => [
        [
            'gender' => 'Male',
            'marital_status' => 'Married',
        ],
        Title::Mr,
    ];

    yield 'Female - Unmarried' => [
        [
            'gender' => 'Female',
            'marital_status' => 'Single',
        ],
        Title::Ms,
    ];

    yield 'Female - Married' => [
        [
            'gender' => 'Female',
            'marital_status' => 'Married',
        ],
        Title::Mrs,
    ];
});

dataset('applicantTypeProvider', function () {
    return [
        'Primary Applicant' => ['isPrimaryApplicant'],
        'Non Primary Applicant' => ['isNonPrimaryApplicant'],
        'Non Borrower' => ['isNonBorrower'],
    ];
});

dataset('personNameProvider', function () {
    return [
        'No name' => ['', '', null],
        'Null name' => [null, null, null],
        'No last name' => ['Michael', '', 'Michael'],
        'No first name' => ['', 'Dyrynda', 'Dyrynda'],
        'Empty name' => ['  ', '  ', null],
        'Extra spaces' => [' Michael    ', '   Dyrynda ', 'Michael Dyrynda'],
    ];
});

dataset('personFullNameProvider', function () {
    return [
        'No name' => ['', '', '', null],
        'Null name' => [null, null, null, null],
        'Full name' => ['John', 'Johnson', 'McJohnson', 'John Johnson McJohnson'],
        'No last name' => ['John', 'Johnson', '', 'John Johnson'],
        'No first name' => ['', 'Johnson', 'McJohnson', 'Johnson McJohnson'],
        'Empty name' => ['  ', '  ', '  ', null],
        'Extra spaces' => [' John    ', '', '  McJohnson ', 'John McJohnson'],
    ];
});

dataset('propertyOwnershipProvider', function () {
    return [
        'Owner occupied' => [fn () => Kinds\Asset::ownerOccupied()],
        'Investment property' => [fn () => Kinds\Asset::investmentProperty()],
    ];
});

dataset('willVoidProvider', function () {
    return [
        'First Name' => [['first_name' => 'Testing']],
        'Last Name' => [['last_name' => 'Also-Testing']],
        'Email' => [['email' => 'testy.test@nodifi.test']],
        'Mobile' => [['mobile_phone' => '0400123456']],
        'Other Mobile' => [['other_phone' => '1800123456']],
    ];
});

dataset('employmentDateProvider', function () {
    return [
        '1 year Current & 2 years Previous' => ['2022-10-24', '2020-10-23', '2022-10-23', true],
        '3 years Current & 0 year Previous' => ['2020-10-24', '2020-09-01', '2020-10-25', true],
        '1 year Current & 1 year Previous' => ['2022-10-24', '2021-10-23', '2022-10-23', false],
        '1 year Current & 0 year Previous' => ['2022-10-26', '2022-10-01', '2022-10-25', false],
    ];
});

dataset('bankruptcyAttributesProvider', function () {
    yield 'null' => [
        [
            'previous_bankrupt' => null,
            'bankruptcy_status' => null,
        ],
        null,
        false,
    ];

    yield 'never bankrupt' => [
        [
            'previous_bankrupt' => YesNo::No->value,
            'bankruptcy_status' => null,
        ],
        BankruptcyClaimed::Never,
        false,
    ];

    yield 'previously discharged from part 9 bankruptcy' => [
        [
            'previous_bankrupt' => YesNo::Yes->value,
            'bankruptcy_status' => BankruptcyStatus::DischargedPart9->value,
        ],
        BankruptcyClaimed::Discharged,
        true,
    ];

    yield 'previously discharged from bankruptcy' => [
        [
            'previous_bankrupt' => YesNo::Yes->value,
            'bankruptcy_status' => BankruptcyStatus::DischargedBankrupt->value,
        ],
        BankruptcyClaimed::Discharged,
        false,
    ];

    yield 'currently in a part 9 bankruptcy' => [
        [
            'previous_bankrupt' => YesNo::Yes->value,
            'bankruptcy_status' => BankruptcyStatus::CurrentlyPart9->value,
        ],
        BankruptcyClaimed::Current,
        true,
    ];

    yield 'currently bankrupt' => [
        [
            'previous_bankrupt' => YesNo::Yes->value,
            'bankruptcy_status' => BankruptcyStatus::CurrentlyBankrupt->value,
        ],
        BankruptcyClaimed::Current,
        false,
    ];
});

it('returns secondary incomes excluding the current income', function () {
    // Create a person with multiple incomes
    $person = Person::factory()
        ->for(Application::factory())
        ->create();

    // Create current income
    $currentIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    // Create secondary income
    $secondaryIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::secondary(),
        ]);

    // Create another secondary income
    $anotherSecondaryIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::secondary(),
        ]);

    // Create a previous income (should not be included)
    $previousIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::previous(),
        ]);

    // Refresh the person model to get latest relationships
    $person->refresh();

    // Get secondary incomes
    $secondaryIncomes = $person->secondaryIncomes;

    expect($secondaryIncomes)
        ->toHaveCount(2)
        ->and($secondaryIncomes->pluck('id'))
        ->toContain($secondaryIncome->id, $anotherSecondaryIncome->id)
        ->not->toContain($currentIncome->id, $previousIncome->id);
});

it('returns empty collection when no secondary incomes exist', function () {
    // Create a person with only current income
    $person = Person::factory()
        ->for(Application::factory())
        ->create();

    $currentIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    // Refresh the person model
    $person->refresh();

    expect($person->secondaryIncomes)
        ->toBeInstanceOf(Collection::class)
        ->toBeEmpty();
});

it('includes current incomes that are not the primary current income', function () {
    $person = Person::factory()
        ->for(Application::factory())
        ->create();

    // Create primary current income
    $primaryCurrentIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    // Create another current income
    $anotherCurrentIncome = Income::factory()
        ->for($person->application)
        ->hasAttached($person)
        ->create([
            'income_situation' => IncomeSituation::current(),
        ]);

    $person->refresh();

    expect($person->secondaryIncomes)
        ->toHaveCount(1)
        ->and($person->secondaryIncomes->first()->id)
        ->toBe($anotherCurrentIncome->id);
});

it('resolves the sent status of a privacy policy', function (Person $person, ?IndividualDetailsStatus $expected) {
    expect($person->privacy_disclosure_status)
        ->toBe($expected);
})->with([
    'no privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->create(),
        fn () => IndividualDetailsStatus::NotSigned,
    ],
    'sent privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->sent())->create(),
        fn () => IndividualDetailsStatus::Sent,
    ],
    'signed privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->signed())->create(),
        fn () => IndividualDetailsStatus::Signed,
    ],
    'expiring privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->expiring())->create(),
        fn () => IndividualDetailsStatus::NotSigned,
    ],
    'expired privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->expired())->create(),
        fn () => IndividualDetailsStatus::Expired,
    ],
    'void privacy disclosure' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->voided())->create(),
        fn () => IndividualDetailsStatus::Void,
    ],
    'commercial application' => [
        fn () => Person::factory()->for(Application::factory()->commercialLending())->has(PrivacyDisclosure::factory()->signed())->create(),
        fn () => IndividualDetailsStatus::Signed,
    ],
]);

it('resolves the status of a manually signed privacy disclosure', function (TermSlug $slug) {
    $person = Person::factory()->create();

    $term = Term::forSlug($slug)->first();

    $commitment = Commitment::factory()->create();

    $commitment->terms()->attach($term);

    $person->commitments()->save($commitment);

    expect($person->privacy_disclosure_status)->toBe(IndividualDetailsStatus::ManuallySigned);
})->with([
    'just privacy' => TermSlug::PrivacyManuallySigned,
    'privacy and cgq' => TermSlug::PrivacyAndCreditGuideQuoteManuallySigned,
]);

it('resolves the sent status of a fact find', function (Person $person, ?IndividualDetailsStatus $expected) {
    expect($person->fact_find_status)
        ->toBe($expected);
})->with([
    'no fact find' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->create(),
        fn () => IndividualDetailsStatus::NotSent,
    ],
    'sent fact find' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual()->hasAttached(User::factory()->create(['email' => 'joe@test.com'])))->create(['email' => 'joe@test.com']),
        fn () => IndividualDetailsStatus::Sent,
    ],
    'commercial application' => [
        fn () => Person::factory()->for(Application::factory()->commercialLending()->hasAttached(User::factory()->create(['email' => 'joe@test.com'])))->create(['email' => 'joe@test.com']),
        fn () => null,
    ],
]);

it('resolves the status of a manually signed credit guide and quote', function () {
    $person = Person::factory()->create();

    $term = Term::forSlug(TermSlug::PrivacyAndCreditGuideQuoteManuallySigned)->first();

    $commitment = Commitment::factory()->create();

    $commitment->terms()->attach($term);

    $person->commitments()->save($commitment);

    expect($person->credit_guide_and_quote_status)->toBe(IndividualDetailsStatus::ManuallySigned);
});

it('resolves the sent status of a credit guide and quote', function (Person $person, ?IndividualDetailsStatus $expected) {
    expect($person->credit_guide_and_quote_status)
        ->toBe($expected);
})->with([
    'no credit guide and quote' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->create(),
        fn () => IndividualDetailsStatus::NotSigned,
    ],
    'sent credit guide and quote' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->sent())->create(),
        fn () => IndividualDetailsStatus::Sent,
    ],
    'signed credit guide and quote' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->signed())->create(),
        fn () => IndividualDetailsStatus::Signed,
    ],
    'void credit guide and quote' => [
        fn () => Person::factory()->for(Application::factory()->consumerIndividual())->has(PrivacyDisclosure::factory()->voided())->create(),
        fn () => IndividualDetailsStatus::Void,
    ],
    'commercial application' => [
        fn () => Person::factory()->for(Application::factory()->commercialEntity())->has(PrivacyDisclosure::factory()->signed())->create(),
        fn () => null,
    ],
]);

it('resolves a manually signed bid status', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 1,
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->primaryApplicant(),
        TermSlug::BidDocumentManuallySigned
    );

    expect($application->primaryApplicant()->bid_status)
        ->toBe(IndividualDetailsStatus::ManuallySigned);
});

it('resolves a null bid status if the application is not bid', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 0,
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    app(CommitToTerm::class)->__invoke(
        $application,
        $actor,
        $application->primaryApplicant(),
        TermSlug::BidDocumentManuallySigned
    );

    expect($application->primaryApplicant()->bid_status)
        ->toBeNull();
});

it('falls back to the applications bid status if the person has not manually signed the bid', function () {
    $actor = $this->resolveActor('user');

    $actor->userSetting()->update([
        'bid' => 1,
    ]);

    $application = Application::factory()
        ->consumerIndividual()
        ->owned($actor)
        ->create();

    expect($application->primaryApplicant()->bid_status)
        ->toBe(IndividualDetailsStatus::NotSent);
});

it('returns the latest non-void document collection request', function () {
    /** @var \App\Models\Application\Person $person */
    $person = Person::factory()->create();

    // Create a non-void request
    DocumentCollectionRequest::factory()->create([
        'recipient_id' => $person->id,
        'revoked_at' => null,
        'expires_at' => now()->addDay(),
    ]);

    // Create a void (expired) request
    DocumentCollectionRequest::factory()->create([
        'recipient_id' => $person->id,
        'expires_at' => now()->subDay(),
    ]);

    // Create a void (revoked) request
    DocumentCollectionRequest::factory()->create([
        'recipient_id' => $person->id,
        'revoked_at' => now(),
    ]);

    // Create a newer non-void request
    $latestActiveRequest = DocumentCollectionRequest::factory()->create([
        'recipient_id' => $person->id,
        'revoked_at' => null,
        'expires_at' => now()->addDays(2),
        'created_at' => now()->addHour(),
    ]);

    expect($person->active_document_collection_request->id)->toBe($latestActiveRequest->id);
});

it('can play multiple roles on the part tree', function () {
    $person = Person::factory()
        ->applicant()
        ->director()
        ->keyContact()
        ->create();

    expect($person->roles->toArray())
        ->toEqualCanonicalizing([Kinds\Part::applicant(), Kinds\Part::director(), Kinds\Part::keyContact()]);
});
