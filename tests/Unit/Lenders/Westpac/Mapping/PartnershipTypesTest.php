<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\PartnershipsType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use Tests\Concerns\MatchesSnapshots;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class PartnershipTypesTest extends TenantedTestCase
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_partnerships_type()
    {
        $this->assertMatchesXmlSnapshot($this->xmlWithoutUniqueIdentifiers(
            PartnershipsType::fromApplication(
                Application::factory()->has(
                    Business::factory([
                        'kind_id' => Kinds\Business::partnership(),
                        'business_legal_name' => 'A Test Business',
                        'abn_number' => '12345678901',
                        'acn_number' => '345678901',
                        'date_registered_abn' => '2023-01-01',
                        'gst_registered' => 'No',
                    ])
                )->create()
            )->toArray()
        ));
    }

    /** @test */
    public function it_correctly_serialises_partnerships_type()
    {
        $dto = PartnershipsType::fromApplication(
            Application::factory()
                ->has(
                    Business::factory([
                        'kind_id' => Kinds\Business::partnership(),
                        'business_legal_name' => 'A Test Partnership',
                        'abn_number' => '12345678901',
                        'acn_number' => '345678901',
                        'date_registered_abn' => '2023-01-01',
                        'gst_registered' => 'No',
                    ])
                )
                ->has(
                    Business::factory([
                        'kind_id' => Kinds\Business::company(),
                        'business_legal_name' => 'A Test Company',
                        'abn_number' => '23456789012',
                        'acn_number' => '456789012',
                        'date_registered_abn' => '2022-01-01',
                        'gst_registered' => 'No',
                    ])
                )
                ->create()
        )->toArray();

        $this->assertCount(1, $dto['Partnership']);

        $this->assertSame('A Test Partnership', $dto['Partnership'][0]['PartnershipName']);
        $this->assertSame('12345678901', $dto['Partnership'][0]['CompanyNumber']['ABN']);
        $this->assertSame('345678901', $dto['Partnership'][0]['CompanyNumber']['ACN']);
        $this->assertSame('1/1/2023', $dto['Partnership'][0]['CompanyNumber']['DateABNRegistered']);
        $this->assertSame('No', $dto['Partnership'][0]['OrgRegisteredForGST']);
    }
}
