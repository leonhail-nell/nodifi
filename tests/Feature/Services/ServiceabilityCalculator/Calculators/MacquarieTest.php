<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Macquarie;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Macquarie as MacquarieHems;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('MacquarieHemsServiceabilityCalculator')]
class MacquarieTest extends MacquarieHems
{
    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(680, $calculator->minimumRentSingle());
        $this->assertSameAmount(680, $calculator->minimumRentPartnered());
        $this->assertSameAmount(2600, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }

    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Macquarie::make($input);
    }
}
