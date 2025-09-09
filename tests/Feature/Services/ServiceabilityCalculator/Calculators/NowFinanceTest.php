<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\NowFinance;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems\Macquarie as MacquarieHems;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
#[Group('HemsServiceabilityCalculator')]
#[Group('MacquarieHemsServiceabilityCalculator')]
class NowFinanceTest extends MacquarieHems
{
    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(169, $calculator->minimumRentSingle());
        $this->assertSameAmount(169, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(0, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(0, $calculator->dependantAddition());
    }

    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return NowFinance::make($input);
    }
}
