<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant;
use App\Models\Application\Address;
use App\Models\Application\Income;
use App\Models\Application\Occupancy;
use App\Nodifi\Enum\Values\IncomeSituation;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Wisr\ApplicationSubmission;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Submission
 * @group Lenders-Wisr
 * @group Lenders-Wisr-Mapping
 */
final class ApplicantTest extends ApplicationSubmission
{
    use MatchesSnapshots;

    /** @test */
    public function it_omits_previous_international_occupancy_history(): void
    {
        ($applicant = $this->traveler->getApplication()->primaryApplicant())->occupancies()->save(
            Occupancy::factory()->previous()->create([
                'address_id' => Address::factory()->newZealand(),
            ])
        );

        tap(Applicant::fromModel($applicant), function (Applicant $applicant) {
            $this->assertCount(2, $applicant->addresses);
            $this->assertTrue(collect($applicant->addresses)->where('state', 'Auckland')->isEmpty());
        });
    }

    /** @test */
    public function it_omits_centrelink_secondary_income(): void
    {
        ($applicant = $this->traveler->getApplication()->primaryApplicant())->incomes()->save(
            Income::factory()->centrelink()->make([
                'income_situation' => (string) IncomeSituation::secondary(),
                'net_monthly_amount' => null,
                'benefit_amount' => 1234.0,
                'income_period' => 'Monthly',
                'start_date' => '2016-08-01',
                'end_date' => null,
                'employer_name' => 'Temporary Employer Name',
                'business_name' => null,
                'employment_contact_phone' => null,
                'contact_person_direct_mobile' => null,
                'employment_job_status' => null,
                'gross_annual_income' => null,
            ])
        )->application()->associate($this->traveler->getApplication());

        tap(Applicant::fromModel($applicant), function (Applicant $applicant) {
            $this->assertCount(2, $applicant->employments);
            $this->assertTrue(collect($applicant->employments)->where('income_situation', 'Secondary')->isEmpty());
        });
    }
}
