<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Liability;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class LiabilityTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_liability()
    {
        $this->assertMatchesJsonSnapshot(
            Liability::fromPerson($this->application->primaryApplicant())->toArray()
        );
    }
}
