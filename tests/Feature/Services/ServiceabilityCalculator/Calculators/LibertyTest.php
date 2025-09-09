<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators;

use App\Nodifi\Serviceability\Calculator\Calculator;
use App\Nodifi\Serviceability\Calculator\Liberty;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

#[Group('Knowledge')]
#[Group('Serviceability')]
#[Group('ServiceabilityCalculator')]
class LibertyTest extends CalculatorTestCase
{
    #[Test]
    public function it_identifies_calculator_defaults(): void
    {
        $calculator = $this->calculator($this->serviceabilityInput());

        $this->assertSameAmount(650, $calculator->minimumRentSingle());
        $this->assertSameAmount(750, $calculator->minimumRentPartnered());
        $this->assertSameAmount(3625, $calculator->mortgagePercentage());

        $this->assertSameAmount(1217, $calculator->minimumGeneralLivingIndividual());
        $this->assertSameAmount(2409, $calculator->minimumGeneralLivingJoint());

        $this->assertSameAmount(450, $calculator->dependantAddition());
    }

    #[Test]
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1217, $calculator->applicableHems());
        $this->assertSameAmount(1217, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $this->assertSameAmount(2409, $calculator->applicableHems());
        $this->assertSameAmount(2409, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3191, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1191, $calculator->surplus());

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
        $this->assertSameAmount(450, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1667, $calculator->applicableHems());
        $this->assertSameAmount(1667, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(741, $calculator->uncommittedMonthlyIncomeWithJoint());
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
        $this->assertSameAmount(450, $calculator->applicableDependantAddition());
        $this->assertSameAmount(2859, $calculator->applicableHems());
        $this->assertSameAmount(2859, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(741, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(741, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(741, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2741, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(741, $calculator->surplus());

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
        $this->assertSameAmount(900, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1654.50, $calculator->applicableHems());
        $this->assertSameAmount(1654.50, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(291, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(291, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(2291, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(291, $calculator->surplus());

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
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(0));

        $this->assertSameAmount(4000, $calculator->applicableAccommodationExpense());
        $this->assertSameAmount(0, $calculator->applicableDependantAddition());
        $this->assertSameAmount(1204.50, $calculator->applicableHems());
        $this->assertSameAmount(1204.50, $calculator->minimumGeneralLivingApplicable());

        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomePrimary());
        $this->assertSameAmount(1191, $calculator->uncommittedMonthlyIncomeWithJoint());
        $this->assertSameAmount(1600, $calculator->uncommittedMonthlyIncomeWithNonBorrowingSpouse());
        $this->assertSameAmount(3191, $calculator->uncommittedMonthlyIncomeBeforeNewCommitment());
        $this->assertSameAmount(1191, $calculator->surplus());

        $this->assertTrue($calculator->servicesOnPrimaryAlone());
        $this->assertTrue($calculator->servicesWithJoint());
        $this->assertTrue($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::primary(), $calculator->applicableCalculation());

        $this->assertTrue($calculator->serviceable());
    }

    protected function calculator(ServiceabilityInput $input): Calculator
    {
        return Liberty::make($input);
    }
}
