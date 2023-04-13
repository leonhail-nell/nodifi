<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\MoneyPlace;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\MacquarieTest;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group MacquarieHemsServiceabilityCalculator
 */
class MoneyPlaceTest extends MacquarieTest
{
    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return MoneyPlace::make($input);
    }

    /** @test */
    public function it_identifies_calculator_defaults()
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(600, $calculator->minimumRentSingle());
        $this->assertSameAmount(600, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }
}
