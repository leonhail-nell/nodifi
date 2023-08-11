<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address;
use App\Nodifi\Enum\Values\State;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class AddressTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_applicant_address()
    {
        $this->assertMatchesJsonSnapshot(
            Address::fromModel($this->application->primaryApplicant()->occupancies->first->isCurrent())->toArray(),
        );
    }

    /** @test */
    public function it_removes_address_if_state_outside_australia()
    {
        $occupancy = $this->application->primaryApplicant()->occupancies->first->isPrevious();
        $occupancy->address->update([
            'state' => (string) State::outsideAustralia(),
        ]);

        $this->assertNotEquals((string) State::outsideAustralia(), data_get(
            Address::fromPerson($this->application->primaryApplicant()), '0.state'
        ));
    }
}
