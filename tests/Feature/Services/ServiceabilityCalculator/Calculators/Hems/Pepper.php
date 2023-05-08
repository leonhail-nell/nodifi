<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Pepper extends Hems
{
    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2971.36, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(628.64, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(628.64, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(628.64, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2628.64, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(628.64, $calculator->surplus());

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
        $this->assertSameAmount(3944.32, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1655.68, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-344.32, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(3369.68, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(230.32, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(230.32, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(230.32, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2230.32, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(230.32, $calculator->surplus());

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
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(4237.43, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1362.57, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-637.43, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(3944.32, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-344.32, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1655.68, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-344.32, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(4237.43, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-637.43, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1362.57, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-637.43, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }
}
