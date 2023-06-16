<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Spouse;
use App\Models\Application\Application;
use App\Models\Application\Income;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class SpouseTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_spouse()
    {
        $application = Application::factory()->consumerIndividualNbs()->create();

        $application->people->first->isNonBorrower()->incomes()->save(
            Income::factory()->currentPaygEmployment()->create()
        );

        $this->assertMatchesJsonSnapshot(Spouse::fromModel($application)->toArray());
    }

    /** @test */
    public function it_returns_null_when_application_is_not_nbs()
    {
        $application = Application::factory()->consumerIndividual()->create();

        $this->assertNull(Spouse::fromModel($application));
    }
}
