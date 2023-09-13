<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipType;
use App\Models\Application\Business;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class PartnershipTypeTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_partnership_type()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
            PartnershipType::fromBusiness(Business::factory()->make([
                'business_legal_name' => 'A Test Business',
                'abn_number' => '89105230019',
                'acn_number' => '105230019',
                'date_registered_abn' => '2023-01-01',
                'gst_registered' => 'No',
            ]))->toArray()
        ));
    }

    /** @test */
    public function it_correctly_serialises_partnership_type()
    {
        $dto = PartnershipType::fromBusiness(Business::factory()->make([
            'business_legal_name' => 'A Test Business',
            'abn_number' => '89105230019',
            'acn_number' => '105230019',
            'date_registered_abn' => '2023-01-01',
        ]))->toArray();

        $this->assertSame('A Test Business', $dto['PartnershipName']);
        $this->assertSame('89105230019', $dto['CompanyNumber']['ABN']);
        $this->assertSame('105230019', $dto['CompanyNumber']['ACN']);
        $this->assertSame('1/1/2023', $dto['CompanyNumber']['DateABNRegistered']);
    }
}
