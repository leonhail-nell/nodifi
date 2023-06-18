<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class IndividualTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_applicant()
    {
        $individual = Individual::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $individual,
                ['residential.postal.address']
            )
        );
    }
}
