<?php

namespace Tests\Unit\Lenders\Westpac\Mapping;

use App\Lenders\Integrations\Westpac\DataTransferObjects\ApplicationType;
use App\Lenders\Integrations\Westpac\Enum\Application\LenderName;
use App\Lenders\Integrations\Westpac\Enum\DealType;
use Tests\TestCase;

/**
 * @group Lenders
 * @group Lenders-Mapping
 * @group Lenders-Westpac
 * @group Lenders-Westpac-Mapping
 */
class ApplicationTypeTest extends TestCase
{
    /**
     * @test
     *
     * @dataProvider dealTypeProvider
     */
    public function it_maps_deal_type_correctly(LenderName $lender, DealType $dealType)
    {
        $application = ApplicationType::make([
            'UniqueID' => 'test',
            'lenderName' => $lender,
        ]);

        $this->assertSame($dealType, $application->dealType);
    }

    public function dealTypeProvider(): iterable
    {
        yield 'Westpac' => [LenderName::Westpac, DealType::DriveXpress];
        yield 'Capital Finance' => [LenderName::CapitalFinance, DealType::RapidDecisioningMotorVehicle];
    }
}
