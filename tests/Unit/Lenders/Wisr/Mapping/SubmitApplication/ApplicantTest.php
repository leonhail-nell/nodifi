<?php

namespace Tests\Unit\Lenders\Wisr\Mapping\SubmitApplication;

use App\Lenders\Integrations\Wisr\DataTransferObjects\SubmitApplication\Applicant;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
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
}
