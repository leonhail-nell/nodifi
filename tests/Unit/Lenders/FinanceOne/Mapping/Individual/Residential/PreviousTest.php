<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential\Previous;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class PreviousTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_previous_occupancy()
    {
        $this->assertMatchesJsonSnapshot(
            Previous::fromOccupancy($this->application->primaryApplicant()->previous_occupancy)->toArray()
        );
    }
}
