<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Employment;
use Illuminate\Support\Carbon;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class EmploymentTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_employment_object(): void
    {
        Carbon::setTestNow('2023-02-28');

        $this->assertMatchesJsonSnapshot(
            Employment::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_null_industry_in_previous_employment(): void
    {
        $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isPrevious();
        $income->update([
            'lender_wisr_industry' => null,
        ]);

        $this->assertSame('', Employment::fromModel($income)->toArray()['industry']);
    }
}
