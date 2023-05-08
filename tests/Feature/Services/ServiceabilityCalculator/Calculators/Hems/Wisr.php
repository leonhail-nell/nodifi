<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Wisr extends Hems
{
    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2797.18, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(802.82, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(802.82, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(802.82, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2802.82, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(802.82, $calculator->surplus());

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
        $this->assertSameAmount(3780.09, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1819.91, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-180.09, $calculator->surplus());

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
        $this->assertSameAmount(3182.55, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(417.45, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(417.45, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(417.45, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2417.45, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(417.45, $calculator->surplus());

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
        $this->assertSameAmount(4070.20, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1529.80, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-470.20, $calculator->surplus());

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
        $this->assertSameAmount(3780.09, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-180.09, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1819.91, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-180.09, $calculator->surplus());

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
        $this->assertSameAmount(4070.20, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(-470.20, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(1529.80, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(-470.20, $calculator->surplus());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }
}
