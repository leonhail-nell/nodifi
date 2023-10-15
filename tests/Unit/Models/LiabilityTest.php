<?php

namespace Tests\Unit\Models;

use App\Models\Application\Liability;
use App\Nodifi\Enum\Kinds;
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

    /**
     * @test
     *
     * @dataProvider propertyProvider
     */
    public function it_identifies_property_liabilities(callable $kind)
    {
        $this->assertTrue(
            Liability::make(['kind_id' => $kind()])->isProperty()
        );
    }

    /**
     * @test
     *
     * @dataProvider realEstateProvider
     */
    public function it_identifies_loan_real_estate(callable $kind, bool $assertion): void
    {
        $this->assertSame($assertion, Liability::make(['kind_id' => $kind()])->isRealEstate());
    }

    public function creditCardProvider(): array
    {
        return [
            'Credit Card' => [fn () => Kinds\Liability::creditCard(), true],
            'Fuel Card' => [fn () => Kinds\Liability::fuelCard(), true],
            'Line of credit' => [fn () => Kinds\Liability::lineOfCreditUnsecured(), true],
            'Overdraft' => [fn () => Kinds\Liability::overdraft(), true],
            'Store card' => [fn () => Kinds\Liability::storeCard(), true],
            'Null' => [fn () => null, false],
        ];
    }

    public function personalLoanProvider(): array
    {
        return [
            'Unsecured Personal Loan' => [fn () => Kinds\Liability::unsecuredPersonalLoan(), true],
            'Other Loan' => [fn () => Kinds\Liability::otherLoan(), false],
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

    public function propertyProvider(): array
    {
        return [
            'Owner occupied' => [fn () => Kinds\Liability::mortgageOwnerOccupied()],
            'Investment property' => [fn () => Kinds\Liability::mortgageInvestment()],
        ];
    }

    public function realEstateProvider(): array
    {
        return [
            'Line of Credit - Secured' => [fn () => Kinds\Liability::lineOfCreditSecured(), true],
            'Mortgage Investment' => [fn () => Kinds\Liability::mortgageInvestment(), true],
            'Mortgage Owner Occupied' => [fn () => Kinds\Liability::mortgageOwnerOccupied(), true],
            'Null' => [fn () => null, false],
        ];
    }
}
