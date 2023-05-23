<?php

namespace Tests\Unit\Lenders\Wisr\Mapping;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant\SignificantPlannedChanges;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class SignificantPlannedChangesTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_sets_significant_planned_changes_object(): void
    {
        $application = Application::factory()->create();
        $person = $application->people()->save(
            Person::factory()->make([
                'lender_wisr_has_significant_plan' => true,
                'lender_wisr_expense_increase_short_term' => true,
                'lender_wisr_expense_increase_long_term' => true,
                'lender_wisr_income_decrease_short_term' => true,
                'lender_wisr_income_decrease_long_term' => true,
            ])
        );
        $this->assertMatchesJsonSnapshot(
            SignificantPlannedChanges::fromModel($person)->toArray()
        );
    }
}
