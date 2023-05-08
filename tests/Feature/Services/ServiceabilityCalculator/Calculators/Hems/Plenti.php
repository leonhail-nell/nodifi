<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Plenti extends Hems
{
    /** @test */
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1192.05, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $this->assertSameAmount(2345.92, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3254.08, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1254.08, $calculator->surplus());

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
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1507.93, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2937.99, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2662.01, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(662.01, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2345.92, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1254.08, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3254.08, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1254.08, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    /** @test */
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(1));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2937.99, $calculator->applicableHems());
        $this->assertSameAmount(0, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(662.01, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2662.01, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(662.01, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }
}
