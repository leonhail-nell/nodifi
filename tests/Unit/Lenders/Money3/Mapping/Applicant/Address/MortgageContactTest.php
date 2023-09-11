<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant\Address;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\MortgageContact;
use App\Models\Application\Liability;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class MortgageContactTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_mortgage_contact()
    {
        $occupancy = Occupancy::factory()
            ->current()
            ->ownerOccupied()
            ->for(Person::factory()->has(Liability::factory()->mortgageOwner()))
            ->create();

        $this->assertMatchesJsonSnapshot(MortgageContact::fromResidentialSituation($occupancy)->toArray());
    }

    /** @test */
    public function it_returns_null_when_occupancy_is_not_mortgage_occupied()
    {
        $occupancy = Occupancy::factory()
            ->current()
            ->rentingAgent()
            ->create();

        $this->assertNull(MortgageContact::fromResidentialSituation($occupancy));
    }

    /** @test */
    public function it_returns_null_when_occupancy_is_not_current()
    {
        $occupancy = Occupancy::factory()
            ->previous()
            ->ownerOccupied()
            ->create();

        $this->assertNull(MortgageContact::fromResidentialSituation($occupancy));
    }
}
