<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Pepper;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Pepper as PepperHems;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group PepperHemsServiceabilityCalculator
 */
class PepperTest extends PepperHems
{
    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Pepper::make($input);
    }

    /** @test */
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(680, $calculator->minimumRentSingle());
        $this->assertSameAmount(680, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }
}
