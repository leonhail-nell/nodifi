<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Latitude extends Hems
{
    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2884.96, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(715.04, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(715.04, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(715.04, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2715.04, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(715.04, $calculator->surplus());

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
        $this->assertSameAmount(3916.64, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1683.36, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-316.64, $calculator->surplus());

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
        $this->assertSameAmount(3289.52, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(310.48, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(310.48, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(310.48, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2310.48, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(310.48, $calculator->surplus());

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
        $this->assertSameAmount(4261.92, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1338.08, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-661.92, $calculator->surplus());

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
        $this->assertSameAmount(3916.64, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-316.64, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1683.36, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-316.64, $calculator->surplus());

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
        $this->assertSameAmount(4261.92, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-661.92, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1338.08, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-661.92, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }
}
