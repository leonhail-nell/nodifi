<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Liability;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class LiabilityTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_liability()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Liability::fromModel($this->application->primaryApplicant()->liabilities->first())->toArray(),
                ['owners', 'expenseId']
            )

        );
    }

    /** @test */
    public function it_links_to_owners()
    {
        $liability = Liability::fromModel($this->application->primaryApplicant()->liabilities->first())->toArray();

        $this->assertEquals(1, count($liability['owners']));
    }
}
