<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\DriverLicence;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Medicare;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Applicant\Identities\Passport;
use App\Models\Application\Person;
use Illuminate\Support\Carbon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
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

        Carbon::setTestNow('2023-02-21');
    }

    /** @test */
    public function it_handles_applicant_with_drivers_licence_details(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->withDriversLicence()->make();

        $this->assertMatchesJsonSnapshot(
            $dto = DriverLicence::fromModel($person)->toArray()
        );

        $this->assertSame('31/12/2023', $dto['expiryDate']);
        $this->assertSame('sa', $dto['state']);
    }

    /** @test */
    public function it_handles_applicant_without_drivers_licence_details(): void
    {
        $this->assertNull(DriverLicence::fromModel(
            /** @var \App\Models\Application\Person */
            Person::factory()->withoutDriversLicence()->make()
        ));
    }

    /** @test */
    public function it_handles_applicant_with_medicare_details(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->withMedicare()->make([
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
    public function it_handles_without_medicare_details(): void
    {
        $this->assertNull(Medicare::fromModel(
            /** @var \App\Models\Application\Person */
            Person::factory()->withoutMedicare()->make()
        ));
    }

    /**
     * @test
     *
     * @dataProvider middleNameProvider
     */
    public function it_handles_applicant_middle_name_for_medicare(?string $middleName, ?string $expected): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->withMedicare()->make([
            'middle_name' => $middleName,
        ]);

        $this->assertMatchesJsonSnapshot(
            $dto = Medicare::fromModel($person)->toArray()
        );

        $this->assertSame('Green', $dto['cardColour']);
        $this->assertSame('12/2023', $dto['expiryDate']);
        $this->assertSame($expected, $dto['middleNameInitial']);
    }

    /** @test */
    public function it_handles_applicant_with_passport_details(): void
    {
        /** @var \App\Models\Application\Person */
        $person = Person::factory()->withPassport()->make();

        $this->assertMatchesJsonSnapshot(
            $dto = Passport::fromModel($person)->toArray()
        );

        $this->assertSame('australia', $dto['country']);
    }

    /** @test */
    public function it_handles_without_passport_details(): void
    {
        $this->assertNull(Passport::fromModel(
            /** @var \App\Models\Application\Person */
            Person::factory()->withoutPassport()->make()
        ));
    }

    public function middleNameProvider(): array
    {
        return [
            'null' => [null, null],
            'empty string' => ['', null],
            'actual value' => ['Drake', 'D'],
        ];
    }
}
