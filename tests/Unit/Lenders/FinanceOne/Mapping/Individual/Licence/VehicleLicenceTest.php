<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Licence;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Licence\VehicleLicence;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class VehicleLicenceTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_vehicle_licence()
    {
        $this->assertMatchesJsonSnapshot(
            VehicleLicence::fromPerson($this->application->primaryApplicant())->toArray()
        );
    }
}
