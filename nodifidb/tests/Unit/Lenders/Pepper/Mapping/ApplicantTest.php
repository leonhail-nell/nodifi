<?php

namespace Tests\Unit\Lenders\Pepper\Mapping;

use App\Lenders\Integrations\Pepper\DataTransferObjects\AdditionalIndividualApplicant;
use App\Lenders\Integrations\Pepper\DataTransferObjects\PrimaryIndividualApplicant;
use App\Models\Application\Application;
use Database\Seeders\Tests\SubmittableApplicationsTestSeeder;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Pepper\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Pepper
 * @group Lenders-Pepper-Mapping
 */
final class ApplicantTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SubmittableApplicationsTestSeeder::class);

        $this->application = Application::firstWhere('guid', SubmittableApplicationsTestSeeder::APPLICATION_SECURED_PEPPER);
    }

    /** @test */
    public function it_does_not_include_country_if_primary_applicant_country_is_aus()
    {
        $applicant = PrimaryIndividualApplicant::fromModel(
            $this->application->people->first->isPrimaryApplicant()
        );

        $this->assertArrayNotHasKey('country', $applicant->toArray());
    }

    /** @test */
    public function it_does_not_include_country_if_primary_applicant_country_is_not_aus()
    {
        $applicant = $this->application->people->first->isPrimaryApplicant();
        $applicant->primary_country_of_citizenship = 'New Zealand';

        $applicant = PrimaryIndividualApplicant::fromModel($applicant);

        tap($applicant->toArray(), function (array $applicant) {
            $this->assertArrayHasKey('country', $applicant);
            $this->assertSame('NZL', $applicant['country']);
        });
    }

    /** @test */
    public function it_does_not_include_country_if_secondary_applicant_country_is_aus()
    {
        $applicant = AdditionalIndividualApplicant::fromModel(
            $this->application->people->first->isNonPrimaryApplicant()
        );

        $this->assertArrayNotHasKey('country', $applicant->toArray());
    }

    /** @test */
    public function it_does_not_include_country_if_non_primary_applicant_country_is_not_aus()
    {
        $applicant = $this->application->people->first->isNonPrimaryApplicant();
        $applicant->primary_country_of_citizenship = 'New Zealand';

        $applicant = AdditionalIndividualApplicant::fromModel($applicant);

        tap($applicant->toArray(), function (array $applicant) {
            $this->assertArrayHasKey('country', $applicant);
            $this->assertSame('NZL', $applicant['country']);
        });
    }
}
