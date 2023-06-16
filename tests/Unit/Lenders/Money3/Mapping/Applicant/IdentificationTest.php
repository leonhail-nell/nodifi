<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Identification;
use App\Models\Application\Person;
use Illuminate\Support\Carbon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class IdentificationTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider identificationProvider
     */
    public function it_correctly_maps_identification(string $state, string $fromIdentification)
    {
        Carbon::setTestNow('2023-05-02');

        $person = Person::factory()->{$state}()->create();

        $this->assertMatchesJsonSnapshot(Identification::{$fromIdentification}($person)->toArray());
    }

    public function identificationProvider(): iterable
    {
        yield 'Drivers Licence' => ['withDriversLicence', 'fromDriversLicense'];
        yield 'Passport' => ['withPassport', 'fromPassport'];
        yield 'Medicare' => ['withMedicare', 'fromMedicareCard'];
    }
}
