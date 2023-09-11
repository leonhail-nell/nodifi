<?php

namespace Tests\Unit\Lenders\Money3\Mapping\Applicant\Address;

use App\Lenders\Integrations\Money3\DataTransferObjects\Applicant\Address\BoardingOrWithParentContact;
use App\Models\Application\Address;
use App\Models\Application\Occupancy;
use App\Models\Application\Reference;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class BoardingOrWithParentContactTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /**
     * @test
     *
     * @dataProvider residentialSituationProvider
     */
    public function it_correctly_maps_boarding_and_with_parent_contact(string $residentialSituation): void
    {
        $occupancy = Occupancy::factory()
            ->current()
            ->for(Address::factory()->has(Reference::factory([
                'name' => 'Akira Tendo',
                'phone' => '0413688492',
            ])))
            ->create(['residential_situation' => $residentialSituation]);

        $this->assertMatchesJsonSnapshot(BoardingOrWithParentContact::fromResidentialSituation($occupancy)->toArray());
    }

    /** @test */
    public function it_returns_null_when_address_has_no_references()
    {
        $occupancy = Occupancy::factory()
            ->current()
            ->for(Address::factory())
            ->create(['residential_situation' => 'Boarder']);

        $this->assertNull(BoardingOrWithParentContact::fromResidentialSituation($occupancy));
    }

    /** @test */
    public function it_returns_null_when_occupancy_is_not_boarding_and_with_parent()
    {
        $occupancy = Occupancy::factory()
            ->current()
            ->rentingAgent()
            ->create();

        $this->assertNull(BoardingOrWithParentContact::fromResidentialSituation($occupancy));
    }

    /** @test */
    public function it_returns_null_when_occupancy_is_not_current()
    {
        $occupancy = Occupancy::factory()
            ->previous()
            ->ownerOccupied()
            ->create(['residential_situation' => 'Boarder']);

        $this->assertNull(BoardingOrWithParentContact::fromResidentialSituation($occupancy));
    }

    public function residentialSituationProvider(): iterable
    {
        yield 'Boarder' => ['Boarder'];
        yield 'Living With Parents' => ['Living With Parents'];
    }
}
