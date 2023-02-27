<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Occupancy;
use App\Models\Application\Part as PartModel;
use App\Models\Application\Person;
use App\Nodifi\Enum\Kinds\Part;
use Tests\TenantedTestCase;

class PersonTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_primary_applicant()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Application::class)->create();

        $kind = Kind::make()->forceFill(['id' => (string) Part::applicant()]);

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
    public function it_identifies_the_current_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = factory(Occupancy::class)->state('current')->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->current_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_previous_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->create();

        factory(Occupancy::class)->state('current')->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = factory(Occupancy::class)->state('previous')->create();

        $person->occupancies()->save($occupancy);

        $this->assertTrue($person->previous_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_the_correct_previous_occupancy()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->create();

        factory(Occupancy::class)->state('current')->create();

        /** @var \App\Models\Application\Occupancy */
        $occupancy = factory(Occupancy::class)->state('previous')->create([
            'start_date' => '2021-10-28',
            'end_date' => '2022-11-28',
        ]);

        /** @var \App\Models\Application\Occupancy */
        $other = factory(Occupancy::class)->state('previous')->create([
            'start_date' => '2018-10-28',
            'end_date' => '2021-10-27',
        ]);

        $person->occupancies()->save($occupancy);
        $person->occupancies()->save($other);

        $this->assertTrue($person->previous_occupancy->is($occupancy));
    }

    /** @test */
    public function it_identifies_a_primary_person_as_an_applicant()
    {
        $this->assertTrue(
            factory(Person::class)->states(['primary-person', 'applicant'])->create()->isApplicant()
        );

        $this->assertTrue(
            factory(Person::class)->states(['secondary-person', 'applicant'])->create()->isApplicant()
        );

        $this->assertFalse(
            factory(Person::class)->states('director')->create()->isApplicant()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_drivers_licence()
    {
        $this->assertTrue(
            factory(Person::class)->state('with-drivers-licence')->create()->hasDriversLicence()
        );

        $this->assertFalse(
            factory(Person::class)->state('without-drivers-licence')->create()->hasDriversLicence()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_medicare_card()
    {
        $this->assertTrue(
            factory(Person::class)->state('with-medicare')->create()->hasMedicare()
        );

        $this->assertFalse(
            factory(Person::class)->state('without-medicare')->create()->hasMedicare()
        );
    }

    /** @test */
    public function it_determines_a_person_has_a_passport()
    {
        $this->assertTrue(
            factory(Person::class)->state('with-passport')->create()->hasPassport()
        );

        $this->assertFalse(
            factory(Person::class)->state('without-passport')->create()->hasPassport()
        );
    }

    /** @test */
    public function it_identifies_if_its_primary_applicant()
    {
        $this->assertTrue(
            factory(Person::class)->state('applicant')->create()->isPrimaryApplicant()
        );

        $this->assertFalse(
            factory(Person::class)->state('director')->create()->isPrimaryApplicant()
        );
    }

    /** @test */
    public function it_identifies_if_its_non_primary_applicant()
    {
        $this->assertTrue(
            factory(Person::class)->state('non-primary-applicant')->create()->isNonPrimaryApplicant()
        );

        $this->assertFalse(
            factory(Person::class)->state('applicant')->create()->isNonPrimaryApplicant()
        );

        $this->assertFalse(
            factory(Person::class)->state('director')->create()->isNonPrimaryApplicant()
        );
    }

    /** @test */
    public function it_identifies_if_its_non_borrower()
    {
        $this->assertTrue(
            factory(Person::class)->state('non-borrowing-spouse')->create()->isNonBorrower()
        );

        $this->assertFalse(
            factory(Person::class)->state('applicant')->create()->isNonBorrower()
        );
    }

    /**
     * @test
     *
     * @dataProvider applicantTypeProvider
     */
    public function it_identifies_applicant_type_false_when_part_kind_is_null(string $assertion)
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->create();
        $person->parentParts()->save(
            factory(PartModel::class)->make([
                'kind_id' => null,
            ])
        );

        $this->assertNull($person->parentParts()->first()->kind_id);

        $this->assertFalse($person->{$assertion}());
    }

    public function applicantTypeProvider(): array
    {
        return [
            'Primary Applicant' => ['isPrimaryApplicant'],
            'Non Primary Applicant' => ['isNonPrimaryApplicant'],
            'Non Borrower' => ['isNonBorrower'],
        ];
    }
}
