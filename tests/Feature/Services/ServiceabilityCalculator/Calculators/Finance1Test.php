<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Finance1;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
class Finance1Test extends CalculatorTestCase
{
    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(0, $calculator->minimumRentSingle());
        $this->assertSameAmount(0, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(1465, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(2650, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(230, $calculator->dependantAddition());
    }

    #[Test]
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1465, $calculator->applicableHems());
        $this->assertSameAmount(1465, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $this->assertSameAmount(2650, $calculator->applicableHems());
        $this->assertSameAmount(2650, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2950, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(950, $calculator->surplus());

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
        $this->assertSameAmount(230, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1695, $calculator->applicableHems());
        $this->assertSameAmount(1695, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(720, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $calculator = $this->calculator($this->jointApplicantInput(2));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(460, $calculator->applicableDependantAddition());
        $this->assertSameAmount(3110, $calculator->applicableHems());
        $this->assertSameAmount(3110, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(490, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(490, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(490, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2490, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(490, $calculator->surplus());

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
        $this->assertSameAmount(460, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1785, $calculator->applicableHems());
        $this->assertSameAmount(1785, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(490, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(490, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2490, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(490, $calculator->surplus());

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
        $this->assertSameAmount(1325, $calculator->applicableHems());
        $this->assertSameAmount(1325, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(950, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2950, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(950, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Finance1::make($input);
    }
}
