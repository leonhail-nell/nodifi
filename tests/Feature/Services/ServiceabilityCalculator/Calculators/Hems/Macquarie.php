<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Macquarie extends Hems
{
    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2820, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(780, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(780, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(780, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2780, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(780, $calculator->surplus());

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
        $this->assertSameAmount(3835, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1765, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-235, $calculator->surplus());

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
        $this->assertSameAmount(3205, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(395, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(395, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(395, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2395, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(395, $calculator->surplus());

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
        $this->assertSameAmount(4168, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1432, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-568, $calculator->surplus());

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
        $this->assertSameAmount(3835, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-235, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1765, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-235, $calculator->surplus());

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
        $this->assertSameAmount(4168, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-568, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1432, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-568, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }
}
