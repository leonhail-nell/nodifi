<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\AssertsMoney;
use Tests\Feature\Services\ServiceabilityCalculator\Concerns\HasServiceabilityInput;
use Tests\KnowledgeTestCase;

abstract class CalculatorTestCase extends KnowledgeTestCase
{
    use AssertsMoney;
    use HasServiceabilityInput;
    use MatchesSnapshots;

    abstract protected function calculator(ServiceabilityInput $input): Calculator;

    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_joint_applicant_with_no_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_single_applicant_with_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_joint_applicant_with_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $this->notImplemented();
    }

    #[Test]
    public function it_returns_calculation_as_an_array(): void
    {
        $this->assertMatchesSnapshot($this->calculator($this->serviceabilityInput())->toArray());
    }

    protected function notImplemented()
    {
        $this->markTestIncomplete(__FUNCTION__.' not implemented');
    }
}
