<?php

namespace Tests\Feature\Services\ServiceabilityCalculator\Calculators\Hems;

use App\Nodifi\Serviceability\Enum\ApplicableCalculation;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;

abstract class Macquarie extends Hems
{
    #[Test]
    public function it_services_a_single_applicant_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput());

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

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_dependants(): void
    {
        $calculator = $this->calculator($this->singleApplicantInput(1));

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

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertFalse($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::joint(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_no_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput());

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }

    #[Test]
    public function it_services_a_single_applicant_with_nbs_with_dependants(): void
    {
        $calculator = $this->calculator($this->nonBorrowingSpouseInput(1));

        $this->assertFalse($calculator->servicesOnPrimaryAlone());
        $this->assertFalse($calculator->servicesWithJoint());
        $this->assertFalse($calculator->servicesWithNonBorrowingSpouse());
        $this->assertTrue($calculator->nonBorrowingSpouseWarning());

        EnumAssertions::assertSameEnum(ApplicableCalculation::NBS(), $calculator->applicableCalculation());

        $this->assertFalse($calculator->serviceable());
    }
}
