<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Money3;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
class Money3Test extends CalculatorTestCase
{
    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(433, $calculator->minimumRentSingle());
        $this->assertSameAmount(650, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(1580, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(2340, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(216, $calculator->dependantAddition());
    }

    #[Test]
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1580, $calculator->applicableHems());
        $this->assertSameAmount(1580, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3600, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1600, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_joint_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->jointApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2340, $calculator->applicableHems());
        $this->assertSameAmount(2340, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3260, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1260, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(216, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1796, $calculator->applicableHems());
        $this->assertSameAmount(1796, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1044, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3600, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1600, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_joint_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->jointApplicantInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(216, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2556, $calculator->applicableHems());
        $this->assertSameAmount(2556, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1044, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1044, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1044, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3044, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1044, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(2));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(432, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1386, $calculator->applicableHems());
        $this->assertSameAmount(1386, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(828, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(828, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2828, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(828, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1170, $calculator->applicableHems());
        $this->assertSameAmount(1170, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1260, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3260, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1260, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Money3::make($input);
    }
}
