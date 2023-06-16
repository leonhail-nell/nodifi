<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant;
use Illuminate\Support\Arr;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class ApplicantTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_an_applicant()
    {
        $this->assertMatchesJsonSnapshot(
            Arr::except(
                Applicant::fromModel($this->application->primaryApplicant())->toArray(),
                ['id', 'employments.0.id', 'employments.1.id', 'employments.2.id']
            )
        );
    }

    /** @test */
    public function it_correctly_maps_dependants_and_dependants_age()
    {
        $applicant = $this->application->primaryApplicant();
        $applicant->number_of_dependants = 2;
        $applicant->age_of_dependants = '10,18';
        $applicant->save();

        $applicant = Applicant::fromModel($applicant);

        tap($applicant->toArray(), function (array $applicant) {
            $this->assertArrayHasKey('dependants', $applicant);
            $this->assertArrayHasKey('dependantsAge', $applicant);
            $this->assertSame(2, $applicant['dependants']);
            $this->assertSame('10,18', $applicant['dependantsAge']);
        });
    }

    /** @test */
    public function it_does_not_include_dependants_age_if_dependants_is_zero()
    {
        $applicant = $this->application->primaryApplicant();
        $applicant->number_of_dependants = 0;
        $applicant->save();

        $applicant = Applicant::fromModel($applicant);

        $this->assertArrayNotHasKey('dependantsAge', $applicant->toArray());
    }
}
