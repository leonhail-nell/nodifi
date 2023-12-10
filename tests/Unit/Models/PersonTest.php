<?php

namespace Tests\Unit\Models;

use App\Enums\Person\Title;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Income;
use App\Models\Application\Kind;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Part as PartModel;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Kinds as Kinds;
use Illuminate\Foundation\Testing\Concerns\InteractsWithTime;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    use InteractsWithTime;

    /** @test */
    public function it_identifies_the_primary_applicant(): void
    {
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
    }

    /** @test */
    public function it_identifies_the_current_occupancy(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = Occupancy::factory()->current()->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->current_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_previous_occupancy(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->create();

        Occupancy::factory()->current()->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = Occupancy::factory()->previous()->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->previous_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_correct_previous_occupancy(): void
    {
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
    }

    /** @test */
    public function it_identifies_a_primary_person_as_an_applicant(): void
    {
        $this->assertTrue(
            Person::factory()->primaryPerson()->applicant()->create()->isApplicant()
        );

        $this->assertTrue(
            Person::factory()->secondaryPerson()->applicant()->create()->isApplicant()
        );

        $this->assertFalse(
            Person::factory()->director()->create()->isApplicant()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_drivers_licence(): void
    {
        $this->assertTrue(
            Person::factory()->withDriversLicence()->create()->hasDriversLicence()
        );

        $this->assertFalse(
            Person::factory()->withoutDriversLicence()->create()->hasDriversLicence()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_medicare_card(): void
    {
        $this->assertTrue(
            Person::factory()->withMedicare()->create()->hasMedicare()
        );

        $this->assertFalse(
            Person::factory()->withoutMedicare()->create()->hasMedicare()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_passport(): void
    {
        $this->assertTrue(
            Person::factory()->withPassport()->create()->hasPassport()
        );

        $this->assertFalse(
            Person::factory()->withoutPassport()->create()->hasPassport()
        );
    }

    /** @test */
    public function it_identifies_if_its_primary_applicant(): void
    {
        $this->assertTrue(
            Person::factory()->applicant()->create()->isPrimaryApplicant()
        );

        $this->assertFalse(
            Person::factory()->director()->create()->isPrimaryApplicant()
        );
    }

    /** @test */
    public function it_identifies_if_its_non_primary_applicant(): void
    {
        $this->assertTrue(
            Person::factory()->nonPrimaryApplicant()->create()->isNonPrimaryApplicant()
        );

        $this->assertFalse(
            Person::factory()->applicant()->create()->isNonPrimaryApplicant()
        );

        $this->assertFalse(
            Person::factory()->director()->create()->isNonPrimaryApplicant()
        );
    }

    /** @test */
    public function it_identifies_if_its_non_borrower(): void
    {
        $this->assertTrue(
            Person::factory()->nonBorrowingSpouse()->create()->isNonBorrower()
        );

        $this->assertFalse(
            Person::factory()->applicant()->create()->isNonBorrower()
        );
    }

    /** @test */
    public function it_identifies_if_its_borrower_and_no_parent_parts(): void
    {
        $this->assertFalse(
            Person::factory()->create()->isBorrower()
        );

        $this->assertTrue(
            Person::factory()->applicant()->create()->isBorrower()
        );
    }

    /**
     * @test
     *
     * @dataProvider applicantTypeProvider
     */
    public function it_identifies_applicant_type_false_when_part_kind_is_null(string $assertion): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->create();
        $person->parentParts()->save(
            PartModel::factory()->make([
                'kind_id' => null,
            ])
        );

        $this->assertNull($person->parentParts()->first()->kind_id);

        $this->assertFalse($person->{$assertion}());
    }

    /**
     * @test
     *
     * @dataProvider personNameProvider
     */
    public function it_identifies_person_name(?string $firstName, ?string $lastName, ?string $name)
    {
        $this->assertSame(
            $name,
            Person::make(['first_name' => $firstName, 'last_name' => $lastName])->name()
        );
    }

    /**
     * @test
     *
     * @dataProvider personFullnameProvider
     */
    public function it_identifies_person_full_name(?string $firstName, ?string $middleName, ?string $lastName, ?string $fullname)
    {
        $this->assertSame(
            $fullname,
            Person::make(['first_name' => $firstName, 'middle_name' => $middleName, 'last_name' => $lastName])->fullname()
        );
    }

    /** @test */
    public function it_identifies_person_with_other_citizenship()
    {
        $this->assertFalse(Person::factory()->make()->hasOtherCitizenship());
        $this->assertFalse(Person::factory()->make([
            'primary_country_of_citizenship' => null,
        ])->hasOtherCitizenship());
        $this->assertFalse(Person::factory()->make([
            'primary_country_of_citizenship' => '    ',
        ])->hasOtherCitizenship());

        $this->assertTrue(Person::factory()->otherCitizenship()->make()->hasOtherCitizenship());
    }

    /**
     * @test
     *
     * @dataProvider personTitleProvider
     */
    public function it_identifies_person_title(array $person, Title $title)
    {
        $this->assertSame(Person::make($person)->title, $title->name);
    }

    /** @test */
    public function it_identifies_a_privacy_disclosure()
    {
        $person = Person::factory()->create();

        [$current] = $person->privacyDisclosures()->saveMany([
            PrivacyDisclosure::factory()->current()->make(['person_id' => $person->id]),
            PrivacyDisclosure::factory()->expired()->make(['person_id' => $person->id]),
        ]);

        $this->assertTrue($person->privacyDisclosure->is($current));
    }

    /** @test */
    public function it_identifies_correct_privacy_disclosure()
    {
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
    }

    /** @test */
    public function it_identifies_no_current_privacy_disclosure()
    {
        $this->assertNull(
            Person::factory()->has(PrivacyDisclosure::factory(4)->expired())->create()->privacyDisclosure
        );
    }

    /** @test */
    public function it_identifies_an_orphaned_person()
    {
        $person1 = Person::factory()->create();
        $person2 = Person::factory()->director()->create();

        $this->assertTrue($person1->isOrphan());
        $this->assertFalse($person2->isOrphan());
    }

    /**
     * @test
     *
     * @dataProvider willVoidProvider
     */
    public function it_voids_current_privacy_disclosure_if_details_change(array $changes)
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->has(PrivacyDisclosure::factory()->current())->create();

        $person->update($changes);

        $this->assertTrue($person->privacyDisclosure()->doesntExist());
    }

    /** @test */
    public function it_will_not_void_privacy_disclosure_if_other_details_change()
    {
        $person = Person::factory()->has(PrivacyDisclosure::factory()->current())->create();

        $person->update([
            'date_of_birth' => '1970-01-01',
        ]);

        $this->assertTrue($person->privacyDisclosure()->exists());
    }

    public function it_identifies_current_income()
    {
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
    }

    /** @test */
    public function it_identifies_oldest_current_income_as_current()
    {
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
    }

    /** @test */
    public function it_identifies_oldest_current_income_as_current_when_specifying_kind()
    {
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
    }

    /** @test */
    public function it_identifies_person_has_assets_or_liabilities()
    {
        $this->assertTrue(
            Person::factory()->has(Asset::factory())->create()->hasAssetsOrLiabilities()
        );

        $this->assertTrue(
            Person::factory()->has(Liability::factory())->create()->hasAssetsOrLiabilities()
        );

        $this->assertFalse(
            Person::factory()->create()->hasAssetsOrLiabilities()
        );
    }

    /**
     * @test
     *
     * @dataProvider propertyOwnershipProvider
     */
    public function it_identifies_person_owns_property(callable $kind)
    {
        $this->assertTrue(
            Person::factory()->has(Asset::factory([
                'kind_id' => (string) $kind(),
            ]))->create()->ownsProperty()
        );
    }

    /** @test */
    public function it_identifies_a_person_does_not_own_property()
    {
        $this->assertFalse(
            Person::factory()->create()->ownsProperty()
        );

        $this->assertFalse(
            Person::factory()->has(Asset::factory()->personalAccount())->create()->ownsProperty()
        );
    }

    /** @test */
    public function it_identifies_a_persons_employment()
    {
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
    }

    /** @test */
    public function it_resolves_current_address(): void
    {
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
    }

    /** @test */
    public function it_resolves_current_address_with_no_occupancies(): void
    {
        $this->assertNull(Person::factory()->create()->current_address);
    }

    /** @test */
    public function it_resolves_current_address_with_no_address(): void
    {
        $person = Person::factory()->create();
        $person->occupancies()->save(Occupancy::factory()->current()->make());
        $this->assertNull($person->current_address);
    }

    /** @test */
    public function it_resolves_current_address_no_current_occupancies(): void
    {
        $this->assertNull(Person::factory()->withPreviousOccupancy()->create()->current_address);
    }

    /**
     * @test
     *
     * @dataProvider employmentDateProvider
     */
    public function it_identifies_three_years_employment(
        string $currentStartDate,
        string $previousStartDate,
        string $endDate,
        bool $expected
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
    }

    public function personTitleProvider(): iterable
    {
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
    }

    public function applicantTypeProvider(): array
    {
        return [
            'Primary Applicant' => ['isPrimaryApplicant'],
            'Non Primary Applicant' => ['isNonPrimaryApplicant'],
            'Non Borrower' => ['isNonBorrower'],
        ];
    }

    public function personNameProvider(): array
    {
        return [
            'No name' => ['', '', null],
            'Null name' => [null, null, null],
            'No last name' => ['Michael', '', 'Michael'],
            'No first name' => ['', 'Dyrynda', 'Dyrynda'],
            'Empty name' => ['  ', '  ', null],
            'Extra spaces' => [' Michael    ', '   Dyrynda ', 'Michael Dyrynda'],
        ];
    }

    public function personFullnameProvider(): array
    {
        return [
            'No name' => ['', '', '', null],
            'Null name' => [null, null, null, null],
            'Full name' => ['John', 'Johnson', 'McJohnson', 'John Johnson McJohnson'],
            'No last name' => ['John', 'Johnson', '', 'John Johnson'],
            'No first name' => ['', 'Johnson', 'McJohnson', 'Johnson McJohnson'],
            'Empty name' => ['  ', '  ', '  ', null],
            'Extra spaces' => [' John    ', '', '  McJohnson ', 'John McJohnson'],
        ];
    }

    public function propertyOwnershipProvider(): array
    {
        return [
            'Owner occupied' => [fn () => Kinds\Asset::ownerOccupied()],
            'Investment property' => [fn () => Kinds\Asset::investmentProperty()],
        ];
    }

    public function willVoidProvider(): array
    {
        return [
            'First Name' => [['first_name' => 'Testing']],
            'Last Name' => [['last_name' => 'Also-Testing']],
            'Email' => [['email' => 'testy.test@nodifi.test']],
            'Mobile' => [['mobile_phone' => '0400123456']],
            'Other Mobile' => [['other_phone' => '1800123456']],
        ];
    }

    public function employmentDateProvider(): array
    {
        return [
            '1 year Current & 2 years Previous' => ['2022-10-24', '2020-10-23', '2022-10-23', true],
            '3 years Current & 0 year Previous' => ['2020-10-24', '2020-09-01', '2020-10-25', true],
            '1 year Current & 1 year Previous' => ['2022-10-24', '2021-10-23', '2022-10-23', false],
            '1 year Current & 0 year Previous' => ['2022-10-26', '2022-10-01', '2022-10-25', false],
        ];
    }
}
