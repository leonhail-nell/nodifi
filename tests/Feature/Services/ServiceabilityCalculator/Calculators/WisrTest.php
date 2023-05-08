<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Wisr;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Wisr as WisrHems;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group WisrHemsServiceabilityCalculator
 */
class WisrTest extends WisrHems
{
    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Wisr::make($input);
    }

    /** @test */
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(500, $calculator->minimumRentSingle());
        $this->assertSameAmount(500, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }
}
