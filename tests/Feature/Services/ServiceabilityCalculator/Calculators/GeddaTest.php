<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Gedda;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

/**
 * @group Serviceability
 * @group ServiceabilityCalculator
 */
class GeddaTest extends CalculatorTestCase
{
    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Gedda::make($input);
    }

    /** @test */
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(100, $calculator->minimumRentSingle());
        $this->assertSameAmount(100, $calculator->minimumRentPartnered());
        $this->assertSameAmount(0, $calculator->mortgagePercentage());

        $this->assertSameAmount(1305, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(2265, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(370, $calculator->dependantAddition());
    }

    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1305, $calculator->applicableHems());
        $this->assertSameAmount(1305, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomeWithJoint());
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

    /** @test */
    public function it_services_a_joint_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->jointApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2265, $calculator->applicableHems());
        $this->assertSameAmount(2265, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3335, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1335, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(370, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1675, $calculator->applicableHems());
        $this->assertSameAmount(1675, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(965, $calculator->uncommittedMonthlyIncomeWithJoint());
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

    /** @test */
    public function it_services_a_joint_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->jointApplicantInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(370, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2635, $calculator->applicableHems());
        $this->assertSameAmount(2635, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(965, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(965, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(965, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2965, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(965, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(2));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(740, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1872.50, $calculator->applicableHems());
        $this->assertSameAmount(1872.50, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(595, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(595, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2595, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(595, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1132.50, $calculator->applicableHems());
        $this->assertSameAmount(1132.50, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1335, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3335, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1335, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }
}
