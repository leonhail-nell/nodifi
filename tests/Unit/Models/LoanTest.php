<?php

namespace Tests\Unit\Models;

use App\Documents\DataTransferObjects\Loan as LoanDTO;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\CreditProposalDisclosure;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Application\Loan;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\LenderSubmissionType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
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
    public function it_identifies_secured_loans(string $loanType): void
    {
        $loan = Loan::make([
            'loan_type' => $loanType,
        ]);

        $this->assertTrue($loan->isSecured());
        $this->assertFalse($loan->isUnsecured());
    }

    /** @test */
    public function it_identifies_unsecured_loans(): void
    {
        $loan = Loan::make([
            'loan_type' => 'Unsecured',
        ]);

        $this->assertTrue($loan->isUnsecured());
        $this->assertFalse($loan->isSecured());
    }

    /** @test */
    public function it_identifies_commercial_loans(): void
    {
        tap(Loan::factory()->commercialEntity()->make(), function (Loan $loan) {
            $this->assertTrue($loan->isCommercial());
            $this->assertFalse($loan->isConsumer());
        });
    }

    /** @test */
    public function it_identifies_consumer_loans(): void
    {
        tap(Loan::factory()->consumerIndividual()->make(), function (Loan $loan) {
            $this->assertTrue($loan->isConsumer());
            $this->assertFalse($loan->isCommercial());
        });
    }

    /** @test */
    public function it_correctly_identifies_quote_fields_for_assister_submission(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetAssister()->consumerIndividual()->create();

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
    public function it_correctly_identifies_quote_fields_for_direct_submission(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetLender()->consumerIndividual()->create();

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
    public function it_sets_default_value_for_payment_terms(): void
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->targetLender()->consumerIndividual()->create();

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
    public function it_handles_fallback_of_total_amount_financed(?int $actualTotalAmountFinanced, int $expected): void
    {
        /** @var \App\Models\Application\Loan */
        $loan = Loan::factory()->withApplication()->create([
            'actual_total_amount_financed' => $actualTotalAmountFinanced,
            'requested_required_loan_amount' => 1000,
        ]);

        $this->assertEquals(Money::make($expected), $loan->lender_submission_fields->totalAmountFinanced);
    }

    /** @test */
    public function it_identifies_a_commercial_loan(): void
    {
        $this->assertTrue(
            Loan::factory()->make([
                'finance_for_business_purposes' => 'Yes',
            ])->isCommercial()
        );

        $this->assertFalse(
            Loan::factory()->make([
                'finance_for_business_purposes' => 'No',
            ])->isCommercial()
        );

        $this->assertFalse(
            Loan::factory()->make([
                'finance_for_business_purposes' => null,
            ])->isCommercial()
        );
    }

    /** @test */
    public function it_identifies_a_consumer_loan(): void
    {
        $this->assertTrue(
            Loan::factory()->make([
                'finance_for_business_purposes' => 'No',
            ])->isConsumer()
        );

        $this->assertFalse(
            Loan::factory()->make([
                'finance_for_business_purposes' => 'Yes',
            ])->isConsumer()
        );

        $this->assertTrue(
            Loan::factory()->make([
                'finance_for_business_purposes' => null,
            ])->isConsumer()
        );
    }

    /** @test */
    public function it_updates_actual_lender_when_assister_application_actual_lender_quote_algorithm_slug_changes()
    {
        LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
            'slug' => 'nod-asset-testing',
        ]);

        $loan = Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->create([
                'actual_lender_quote_algorithm_slug' => null,
            ]);

        $loan->update(['actual_lender_quote_algorithm_slug' => 'nod-asset-testing']);

        $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
    }

    /** @test */
    public function it_updates_actual_lender_when_lender_application_selected_lender_quote_algorithm_slug_changes()
    {
        LenderQuoteAlgorithm::factory()->for(Lender::factory(['slug' => 'test-lender']))->create([
            'slug' => 'nod-asset-testing',
        ]);

        $loan = Loan::factory()
            ->for(Application::factory()->targetLender())
            ->create([
                'selected_lender_quote_algorithm_slug' => null,
            ]);

        $loan->update(['selected_lender_quote_algorithm_slug' => 'nod-asset-testing']);

        $this->assertTrue($loan->fresh()->actualLender->is(Lender::firstWhere('slug', 'test-lender')));
    }

    /** @test */
    public function it_sets_actual_lender_null_when_actual_lender_quote_algorithm_is_null_for_assister_application()
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetAssister())
            ->create([
                'actual_lender_quote_algorithm_slug' => 'nod-asset-testing',
            ]);

        $loan->update(['actual_lender_quote_algorithm_slug' => null]);

        $this->assertNull($loan->fresh()->actualLender);
    }

    /** @test */
    public function it_sets_actual_lender_null_when_actual_lender_quote_algorithm_is_null_for_lender_application()
    {
        $loan = Loan::factory()
            ->for(Application::factory()->targetLender())
            ->create([
                'selected_lender_quote_algorithm_slug' => 'nod-asset-testing',
            ]);

        $loan->update(['selected_lender_quote_algorithm_slug' => null]);

        $this->assertNull($loan->fresh()->actualLender);
    }

    /** @test */
    public function it_handles_loan_without_parent_application_when_setting_actual_lender_quote_algorithm()
    {
        $lender = Lender::factory()
            ->has(LenderQuoteAlgorithm::factory(['slug' => 'nod-asset-testing']))
            ->create(['slug' => 'testing']);

        $loan = Loan::factory()->create([
            'actual_lender_id' => null,
            'actual_lender_quote_algorithm_slug' => null,
            'selected_lender_quote_algorithm_slug' => null,
        ]);

        $loan->update(['actual_lender_quote_algorithm_slug' => 'nod-asset-testing']);

        $this->assertNull($loan->fresh()->actualLender);
    }

    /** @test */
    public function it_handles_loan_without_parent_application_when_setting_selected_lender_quote_algorithm()
    {
        $lender = Lender::factory()
            ->has(LenderQuoteAlgorithm::factory(['slug' => 'nod-asset-testing']))
            ->create(['slug' => 'testing']);

        $loan = Loan::factory()->create([
            'actual_lender_id' => null,
            'actual_lender_quote_algorithm_slug' => null,
            'selected_lender_quote_algorithm_slug' => null,
        ]);

        $loan->update(['selected_lender_quote_algorithm_slug' => 'nod-asset-testing']);

        $this->assertTrue($loan->fresh()->actualLender->is($lender));
    }

    /**
     * @test
     *
     * @dataProvider loanPurposeProvider
     */
    public function it_correctly_identifies_loan_purpose(
        callable $loanType,
        callable $personalLoanReason,
        ?string $expected
    ): void {
        $loan = Loan::make([
            'loan_type' => (string) $loanType(),
            'personal_loan_reason' => (string) $personalLoanReason(),
        ]);

        $this->assertSame($expected, (string) $loan->loan_purpose);
    }

    /** @test */
    public function it_voids_current_credit_proposal_disclosure_if_lender_changes()
    {
        $lender = Lender::where('slug', LenderSlug::Pepper)->value('id');

        $loan = Loan::factory()->for(
            Application::factory()->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender,
            ])->current())
        )->create([
            'actual_lender_id' => $lender,
        ]);

        $loan->actualLender()->associate(
            Lender::firstWhere('slug', LenderSlug::Money3)
        )->save();

        $this->assertTrue($loan->application->creditProposalDisclosure()->doesntExist());
        $this->assertSame(1, $loan->application->creditProposalDisclosures()->count());
    }

    /**
     * @test
     *
     * @dataProvider willVoidCpdProvider
     */
    public function it_voids_current_credit_proposal_disclosure_if_details_change(array $changes)
    {
        $lender = Lender::firstWhere('slug', LenderSlug::Pepper);

        $fingerprint = (new LoanDTO(
            amountFinanced: 40_000,
            establishmentFee: 250,
            riskFee: 100,
            ppsrFee: 125,
            totalComission: 0,
            term: 72,
            originationFee: 200
        ))->fingerprint();

        $loan = Loan::factory()->for(
            Application::factory()->has(CreditProposalDisclosure::factory()->current([
                'lender_id' => $lender->id,
                'fingerprint' => $fingerprint,
            ]))
        )->create([
            'actual_lender_id' => $lender->id,
            'actual_total_amount_financed' => 40_000,
            'quoted_bank_fees' => 250,
            'quoted_risk_fee' => 100,
            'quoted_ppsr_fee' => 125,
            'quoted_broker_commission_inc_gst' => 300,
            'quoted_term_months' => 72,
            'quoted_broker_fee' => 200,
        ]);

        $loan->update($changes);

        $this->assertTrue($loan->application->creditProposalDisclosure()->doesntExist());
        $this->assertSame(0, $loan->application->creditProposalDisclosures()->current()->count());
        $this->assertSame(1, $loan->application->creditProposalDisclosures()->void()->count());
    }

    /** @test */
    public function it_does_not_void_credit_proposal_disclosure_if_loan_amount_goes_down()
    {
        $lender = Lender::firstWhere('slug', LenderSlug::Pepper);

        $fingerprint = (new LoanDTO(
            amountFinanced: 40_000,
            establishmentFee: 250,
            riskFee: 100,
            ppsrFee: 125,
            totalComission: 300,
            term: 72,
            originationFee: 200
        ))->fingerprint();

        $loan = Loan::factory()->for(
            Application::factory()->has(CreditProposalDisclosure::factory([
                'lender_id' => $lender->id,
                'fingerprint' => $fingerprint,
            ])->current())
        )->create([
            'actual_lender_id' => $lender->id,
            'actual_total_amount_financed' => 40_000,
            'quoted_bank_fees' => 250,
            'quoted_risk_fee' => 100,
            'quoted_ppsr_fee' => 125,
            'quoted_broker_commission_inc_gst' => 300,
            'quoted_term_months' => 72,
            'quoted_broker_fee' => 200,
        ]);

        $loan->update([
            'actual_total_amount_financed' => 39_999,
        ]);

        $this->assertTrue($loan->application->creditProposalDisclosure()->exists());
        $this->assertSame(1, $loan->application->creditProposalDisclosures()->current()->count());
        $this->assertSame(0, $loan->application->creditProposalDisclosures()->void()->count());
    }

    /** @test */
    public function it_does_not_void_credit_proposal_disclosure_if_other_details_change()
    {
        $loan = Loan::factory()->for(Application::factory())->create([
            'actual_lender_id' => $lender = Lender::where('slug', LenderSlug::Pepper)->value('id'),
            'actual_total_amount_financed' => 40_000,
            'quoted_bank_fees' => 250,
            'quoted_risk_fee' => 100,
            'quoted_ppsr_fee' => 125,
            'quoted_term_months' => 72,
            'quoted_broker_fee' => 200,
        ]);

        $loan->application->creditProposalDisclosures()->save(
            CreditProposalDisclosure::factory([
                'lender_id' => $lender,
                'fingerprint' => LoanDTO::fromLoan($loan)->fingerprint(),
            ])->current()->make()
        );

        $loan->update([
            'quoted_balloon' => 123,
            'submission_comments' => 'no change',
        ]);

        $this->assertTrue($loan->application->creditProposalDisclosure()->exists());
        $this->assertSame(1, $loan->application->creditProposalDisclosures()->current()->count());
        $this->assertSame(0, $loan->application->creditProposalDisclosures()->void()->count());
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

    public function loanPurposeProvider(): iterable
    {
        yield 'Unsecured with reason' => [
            fn () => LoanType::unsecured(),
            fn () => PersonalLoanReason::education(),
            'Education',
        ];

        yield 'Unsecured without reason' => [
            fn () => LoanType::unsecured(),
            fn () => null,
            '',
        ];

        yield 'Secured with reason' => [
            fn () => LoanType::assetFinance(),
            fn () => PersonalLoanReason::education(),
            'Motor or Leisure Vehicle',
        ];

        yield 'Secured without reason' => [
            fn () => LoanType::assetFinance(),
            fn () => null,
            'Motor or Leisure Vehicle',
        ];
    }

    public function willVoidCpdProvider(): array
    {
        return [
            'Total amount financed' => [
                ['actual_total_amount_financed' => 40_001],
            ],
            'Establishment fee' => [
                ['quoted_bank_fees' => 200],
            ],
            'Risk fee' => [
                ['quoted_risk_fee' => 125],
            ],
            'PPSR fee' => [
                ['quoted_ppsr_fee' => 150],
            ],
            'Broker commission' => [
                ['quoted_broker_commission_inc_gst' => 350],
            ],
            'Term' => [
                ['quoted_term_months' => 84],
            ],
            'Origination fee' => [
                ['quoted_broker_fee' => 250],
            ],
        ];
    }
}
