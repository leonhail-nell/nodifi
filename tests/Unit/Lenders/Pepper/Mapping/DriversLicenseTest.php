<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Applicant\DriversLicence;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class DriversLicenseTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_address_for_primary_individual_applicant(): void
    {
        $this->assertMatchesJsonSnapshot(
            DriversLicence::fromModel($this->application->getPrimaryPerson())->toArray()
        );
    }
}
