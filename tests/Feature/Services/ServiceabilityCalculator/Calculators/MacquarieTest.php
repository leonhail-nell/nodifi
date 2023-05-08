<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Macquarie;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Macquarie as MacquarieHems;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 * @group HemsServiceabilityCalculator
 * @group MacquarieHemsServiceabilityCalculator
 */
class MacquarieTest extends MacquarieHems
{
    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Macquarie::make($input);
    }

    /** @test */
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(680, $calculator->minimumRentSingle());
        $this->assertSameAmount(680, $calculator->minimumRentPartnered());
        $this->assertSameAmount(3050, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }
}
