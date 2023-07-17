<?php

namespace Tests\Unit\Models;

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds\Liability as LiabilityKind;
use Tests\TenantedTestCase;

/**
 * @group Models
 */
class LiabilityTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider creditCardProvider
     */
    public function it_identifies_credit_card(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isCreditCard());
    }

    /**
     * @test
     *
     * @dataProvider personalLoanProvider
     */
    public function it_identifies_unsecured_personal_loan(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isUnsecuredPersonalLoan());
    }

    /** @test */
    public function it_identifies_if_its_to_be_paid_out(): void
    {
        $this->assertTrue(Liability::make(['to_be_paid_out' => 'Yes'])->isToBePaidOut());
        $this->assertFalse(Liability::make(['to_be_paid_out' => 'No'])->isToBePaidOut());
    }

    public function creditCardProvider(): array
    {
        return [
            'Credit Card' => [fn () => LiabilityKind::creditCard(), true],
            'Fuel Card' => [fn () => LiabilityKind::fuelCard(), false],
            'Null' => [fn () => null, false],
        ];
    }

    public function personalLoanProvider(): array
    {
        return [
            'Unsecured Personal Loan' => [fn () => LiabilityKind::unsecuredPersonalLoan(), true],
            'Other Loan' => [fn () => LiabilityKind::otherLoan(), false],
            'Null' => [fn () => null, false],
        ];
    }
}
