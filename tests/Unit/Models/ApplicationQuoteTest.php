<?php

declare(strict_types=1);

use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Input\FixedPayment;
use App\Enums\FinancialMethod;
use App\Enums\QuoteType;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(ApplicationQuote::class, function () {
    it('does not load standalone lender comparison', function () {
        /** @var \App\Models\Application\ApplicationQuote */
        $quote = ApplicationQuote::factory()
            ->for(QuoteSetting::factory()->standalone(), 'lenderComparison')
            ->createOne();

        expect($quote->lenderComparison)->toBeNull();
    });

    it('does load an application lender comparison', function () {
        $quote = ApplicationQuote::factory()
            ->for(QuoteSetting::factory()->application(), 'lenderComparison')
            ->create();

        expect($quote)
            ->isLenderComparison()->toBeTrue()
            ->details->toBeInstanceOf(QuoteSetting::class);

        expect($quote->lenderComparison)
            ->not->toBeNull()
            ->quote_type->toBe(QuoteType::Application);
    });

    it('does not load loan calculator that is not an amortisation schedule', function () {
        $quote = ApplicationQuote::factory()
            ->for(Calculator::factory()->financialScorecard(), 'loanCalculator')
            ->create();

        expect($quote->loanCalculator)->toBeNull();
    });

    it('does loan a loan calculator that is an amortisation schedule', function () {
        $quote = ApplicationQuote::factory()
            ->for(Calculator::factory()->amortisation(), 'loanCalculator')
            ->create();

        expect($quote)
            ->isLoanCalculator()->toBeTrue()
            ->details->toBeInstanceOf(AmortisationFormData::class);

        expect($quote->loanCalculator)
            ->not->toBeNull()
            ->type->toBe(CalculatorType::AmortisationCalculator);
    });

    it('identifies lender comparision metadata', function () {
        $quote = ApplicationQuote::factory()
            ->for(QuoteSetting::factory([
                'amount_required' => 12_345.67,
                'balloon_requested' => 1_234.56,
                'term_requested' => 60,
            ])->application()->secured(), 'lenderComparison')
            ->create();

        expect($quote)
            ->loan_amount->toBe(12_345.67)
            ->balloon_amount->toBe(1_234.56)
            ->loan_term->toBe(60);
    });

    it('identifies loan calculator metadata', function () {
        $quote = ApplicationQuote::factory()
            ->for(Calculator::factory()->amortisation(
                purchaseAmount: '12345.67',
                balloon: new FixedPayment(method: FinancialMethod::Dollar, amount: '1234.56', percentage: ''),
                term: '60',
            ), 'loanCalculator')
            ->create();

        expect($quote)
            ->loan_amount->toBe(12_345.67)
            ->balloon_amount->toBe(1_234.56)
            ->loan_term->toBe(60);
    });

    it('handles missing lender comparison metadata', function () {
        $quote = ApplicationQuote::factory()
            ->for(QuoteSetting::factory([
                'amount_required' => null,
                'balloon_requested' => null,
                'term_requested' => null,
            ])->application()->secured(), 'lenderComparison')
            ->create();

        expect($quote)
            ->loan_amount->toBeNull()
            ->balloon_amount->toBeNull()
            ->loan_term->toBeNull();
    });

    it('handles missing loan calculator metadata', function () {
        $quote = ApplicationQuote::factory()
            ->for(Calculator::factory([
                'type' => CalculatorType::AmortisationCalculator,
                'input' => null,
            ]), 'loanCalculator')
            ->create();

        expect($quote)
            ->loan_amount->toBeNull()
            ->balloon_amount->toBeNull()
            ->loan_term->toBeNull();
    });
});
