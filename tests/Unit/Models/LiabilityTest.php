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

    /**
     * @test
     *
     * @dataProvider financialInstitutionProvider
     */
    public function it_identifies_financial_institution_correctly(
        ?string $financialInst,
        ?string $otherInst,
        string $expected
    ): void {
        $this->assertSame($expected, Liability::factory()->make([
            'financial_institution' => $financialInst,
            'other_institution' => $otherInst,
        ])->financial_institution_name);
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

    public function financialInstitutionProvider(): array
    {
        return [
            'Financial Institution is not Other' => [
                'AMP',
                null,
                'AMP',
            ],
            'Financial Institution is Other' => [
                'Other',
                'AMP',
                'AMP',
            ],
            'Financial Institution is Other and not an Enum Value' => [
                'Other',
                'Some Obscure Institution',
                'Some Obscure Institution',
            ],
            'Financial Institution is not Other with a Non-empty Other Field' => [
                'ANZ',
                'Some Obscure Institution',
                'ANZ',
            ],
            'Both are empty' => [
                null,
                null,
                '',
            ],
        ];
    }
}
