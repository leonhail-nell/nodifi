<?php

namespace Tests\Unit\Models;

use App\Models\Application\Loan;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\LenderSubmissionType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
use Tests\Concerns\FactoryHelpers;
use Tests\TenantedTestCase;

/**
 * @group Models
 */
class LoanTest extends TenantedTestCase
{
    /**
     * @test
     *
     * @dataProvider loanTypeProvider
     */
    public function it_identifies_secured_loans(string $loanType)
    {
        $loan = Loan::make([
            'loan_type' => $loanType,
        ]);

        $this->assertTrue($loan->isSecured());
        $this->assertFalse($loan->isUnsecured());
    }

    /** @test */
    public function it_identifies_unsecured_loans()
    {
        $loan = Loan::make([
            'loan_type' => 'Unsecured',
        ]);

        $this->assertTrue($loan->isUnsecured());
        $this->assertFalse($loan->isSecured());
    }

    /** @test */
    public function it_correctly_identifies_quote_fields_for_assister_submission()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-assister',
            'consumer-individual',
        ])->create();

        tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
            $this->assertEquals(Money::make(2000), $fields->balloon);
            $this->assertEquals(Money::make(1654), $fields->brokerCommissionIncGst);
            $this->assertEquals(Money::make(990), $fields->brokerFee);
            $this->assertEquals(Money::make(29000), $fields->monthlyPayments);
            $this->assertEquals(Money::make(35000), $fields->requiredLoanAmount);
            $this->assertEquals(Money::make(39000), $fields->totalAmountFinanced);

            $this->assertSame(60, $fields->termMonths);

            EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
            EnumAssertions::assertSameEnum(LenderSubmissionType::actual(), $fields->type);
            EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
        });
    }

    /** @test */
    public function it_correctly_identifies_quote_fields_for_direct_submission()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-lender',
            'consumer-individual',
        ])->create();

        tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
            $this->assertEquals(Money::make(100), $fields->balloon);
            $this->assertEquals(Money::make(500), $fields->brokerCommissionIncGst);
            $this->assertEquals(Money::make(452.20), $fields->brokerFee);
            $this->assertEquals(Money::make(191800.41), $fields->monthlyPayments);
            $this->assertEquals(Money::make(32000), $fields->requiredLoanAmount);
            $this->assertEquals(Money::make(39000), $fields->totalAmountFinanced);

            $this->assertSame(36, $fields->termMonths);

            EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
            EnumAssertions::assertSameEnum(LenderSubmissionType::quoted(), $fields->type);
            EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
        });
    }

    /** @test */
    public function it_sets_default_value_for_payment_terms()
    {
        /** @var \App\Models\Application\Application */
        $application = FactoryHelpers::factory('applications')->states([
            'target-lender',
            'consumer-individual',
        ])->create();

        $application->loan()->update([
            'requested_payment_terms' => null,
        ]);

        $this->assertNull($application->loan->requested_payment_terms);

        tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
            EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
        });
    }

    /**
     * @test
     *
     * @dataProvider totalAmountFinancedProvider
     */
    public function it_handles_fallback_of_total_amount_financed(?int $actualTotalAmountFinanced, int $expected)
    {
        /** @var \App\Models\Application\Loan */
        $loan = FactoryHelpers::factory('loans')->states('with-application')->create([
            'actual_total_amount_financed' => $actualTotalAmountFinanced,
            'requested_required_loan_amount' => 1000,
        ]);

        $this->assertEquals(Money::make($expected), $loan->lender_submission_fields->totalAmountFinanced);
    }

    public function totalAmountFinancedProvider(): iterable
    {
        yield 'null' => [null, 1000];
        yield 'zero' => [0, 1000];
        yield 'set value' => [1500, 1500];
    }

    public function loanTypeProvider(): iterable
    {
        yield 'Asset Finance' => ['Asset Finance'];
        yield 'Property Finance' => ['Property Finance'];
        yield 'Novated Lease' => ['Novated Lease'];
    }
}
