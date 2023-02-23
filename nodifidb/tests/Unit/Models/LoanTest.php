<?php

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\LenderSubmissionType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Spatie\Enum\Phpunit\EnumAssertions;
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
    public function it_identifies_commercial_loans()
    {
        tap(factory(Loan::class)->states('commercial-entity')->make(), function (Loan $loan) {
            $this->assertTrue($loan->isCommercial());
            $this->assertFalse($loan->isConsumer());
        });
    }

    /** @test */
    public function it_identifies_consumer_loans()
    {
        tap(factory(Loan::class)->states('consumer-individual')->make(), function (Loan $loan) {
            $this->assertTrue($loan->isConsumer());
            $this->assertFalse($loan->isCommercial());
        });
    }

    /** @test */
    public function it_correctly_identifies_quote_fields_for_assister_submission()
    {
        /** @var \App\Models\Application\Application */
        $application = factory(Application::class)->states([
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
            $this->assertSame(5, $fields->termYears());

            EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
            EnumAssertions::assertSameEnum(LenderSubmissionType::actual(), $fields->type);
            EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
        });
    }

    /** @test */
    public function it_correctly_identifies_quote_fields_for_direct_submission()
    {
        /** @var \App\Models\Application\Application */
        $application = factory(Application::class)->states([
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
            $this->assertSame(3, $fields->termYears());

            EnumAssertions::assertSameEnum(PaymentTerm::inArrears(), $fields->paymentTerms);
            EnumAssertions::assertSameEnum(LenderSubmissionType::quoted(), $fields->type);
            EnumAssertions::assertSameEnum(Frequency::monthly(), $fields->paymentFrequency);
        });
    }

    /** @test */
    public function it_sets_default_value_for_payment_terms()
    {
        /** @var \App\Models\Application\Application */
        $application = factory(Application::class)->states([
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
        $loan = factory(Loan::class)->states('with-application')->create([
            'actual_total_amount_financed' => $actualTotalAmountFinanced,
            'requested_required_loan_amount' => 1000,
        ]);

        $this->assertEquals(Money::make($expected), $loan->lender_submission_fields->totalAmountFinanced);
    }

    /** @test */
    public function it_identifies_a_commercial_loan()
    {
        $this->assertTrue(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => 'Yes',
            ])->isCommercial()
        );

        $this->assertFalse(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => 'No',
            ])->isCommercial()
        );

        $this->assertFalse(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => null,
            ])->isCommercial()
        );
    }

    /** @test */
    public function it_identifies_a_consumer_loan()
    {
        $this->assertTrue(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => 'No',
            ])->isConsumer()
        );

        $this->assertFalse(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => 'Yes',
            ])->isConsumer()
        );

        $this->assertTrue(
            factory(Loan::class)->make([
                'finance_for_business_purposes' => null,
            ])->isConsumer()
        );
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

    /**
     * @test
     *
     * @dataProvider lenderLoanTypeProvider
     */
    public function it_updates_actual_lender_quote_algorithm_slug_when_actual_lender_is_updated(
        string $loanType,
        string $lender,
        string $lenderSlug,
        string $applicationType
    ) {
        $loan = factory(Loan::class)->states(['with-application', $applicationType])->create([
            'loan_type' => $loanType,
        ]);

        $loan->update(['actual_lender' => $lender]);

        $this->assertSame($lenderSlug, $loan->actual_lender_quote_algorithm_slug);
    }

    public function lenderLoanTypeProvider(): iterable
    {
        yield 'Pepper' => ['Asset Finance', 'pepper', 'nod-asset-pepper', 'commercial-entity'];
        yield 'Pepper Consumer' => ['Asset Finance', 'pepper', 'nod-asset-pepper-consumer', 'consumer-individual'];
        yield 'Plenti Auto' => ['Asset Finance', 'plenti', 'nod-asset-plenti', 'commercial-entity'];
        yield 'Plenti Personal' => ['Unsecured', 'plenti', 'api-personal-plenti', 'consumer-individual'];
        yield 'Liberty Commercial' => ['Asset Finance', 'liberty', 'nod-asset-liberty-commercial', 'commercial-entity'];
        yield 'Liberty' => ['Asset Finance', 'liberty', 'nod-asset-liberty', 'consumer-individual'];
        yield 'Wisr Auto' => ['Asset Finance', 'wisr', 'nod-asset-wisr-auto', 'commercial-entity'];
        yield 'Wisr' => ['Unsecured', 'wisr', 'nod-personal-wisr', 'consumer-individual'];
    }
}
