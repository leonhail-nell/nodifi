<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\DriverLicence;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Medicare;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
class IdentitiesTest extends TestCase
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2023-02-21');
    }

    /** @test */
    public function it_handles_applicant_with_drivers_licence_details()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->state('with-drivers-licence')->make();

        $this->assertMatchesJsonSnapshot(
            $dto = DriverLicence::fromModel($person)->toArray()
        );

        $this->assertSame('31/12/2023', $dto['expiryDate']);
        $this->assertSame('sa', $dto['state']);
    }

    /** @test */
    public function it_handles_applicant_without_drivers_licence_details()
    {
        $this->assertNull(DriverLicence::fromModel(
            /** @var \App\Models\Application\Person */
            factory(Person::class)->state('without-drivers-licence')->make()
        ));
    }

    /** @test */
    public function it_handles_applicant_with_medicare_details()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->state('with-medicare')->make([
            'middle_name' => 'drake',
        ]);

        $this->assertMatchesJsonSnapshot(
            $dto = Medicare::fromModel($person)->toArray()
        );

        $this->assertSame('Green', $dto['cardColour']);
        $this->assertSame('12/2023', $dto['expiryDate']);
        $this->assertSame('D', $dto['middleNameInitial']);
    }

    /** @test */
    public function it_handles_without_medicare_details()
    {
        $this->assertNull(Medicare::fromModel(
            /** @var \App\Models\Application\Person */
            factory(Person::class)->state('without-medicare')->make()
        ));
    }

    /** @test */
    public function it_handles_applicant_with_passport_details()
    {
        /** @var \App\Models\Application\Person */
        $person = factory(Person::class)->state('with-passport')->make();

        $this->assertMatchesJsonSnapshot(
            $dto = Passport::fromModel($person)->toArray()
        );

        $this->assertSame('Australia', $dto['country']);
    }

    /** @test */
    public function it_handles_without_passport_details()
    {
        $this->assertNull(Passport::fromModel(
            /** @var \App\Models\Application\Person */
            factory(Person::class)->state('without-passport')->make()
        ));
    }
}
