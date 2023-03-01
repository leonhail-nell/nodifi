<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Employment;
use Illuminate\Support\Facades\Date;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class EmploymentTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_employment_object()
    {
        Date::setTestNow('2023-02-28');
        $this->assertMatchesJsonSnapshot(
            Employment::fromModel(
                $this->traveler->getApplication()->getPrimaryPerson()->incomes->first(),
            )->toArray()
        );
    }

    /** @test */
    public function it_handles_null_industry_in_previous_employment()
    {
        $income = $this->traveler->getApplication()->getPrimaryPerson()->incomes->first->isPrevious();
        $income->update([
            'lender_wisr_industry' => null,
        ]);

        $this->assertSame('', Employment::fromModel($income)->toArray()['industry']);
    }
}
