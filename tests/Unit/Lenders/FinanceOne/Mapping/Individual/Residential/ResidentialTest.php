<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Residential;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Residential;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class ResidentialTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_residential()
    {
        $residential = Residential::fromPerson($this->application->primaryApplicant())->toArray();

        $this->assertMatchesJsonSnapshot(
            Arr::except(
                $residential,
                ['postal.address']
            )
        );

        $this->assertIsObject($residential['postal']['address']);
        $this->assertEmpty((array) $residential['postal']['address']);

    }
}
