<?php

declare(strict_types=1);

use App\ApplicationForms\Data\Models\UpdateLoanData;
use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\Input;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Calculators\StructuredPayments\Enums\PaymentFrequency;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(UpdateLoanData::class, function () {
    it('resolves the data object from loan calculator', function () {
        $input = new Input(
            type: AmortisationCalculatorType::ChattelMortgageSSA,
            periods: 60,
            fundingAmount: Money::make(65_000),
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            itcApplicable: false,
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inArrears(),
        );

        $output = app(CalculateStructuredPayments::class)->__invoke($input);

        expect(UpdateLoanData::fromLoanCalculatorActuals($input, $output))
            ->toBeInstanceOf(UpdateLoanData::class)
            ->requested_required_loan_amount->toEqual(new Optional())
            ->requested_balloon->toEqual(new Optional())
            ->personal_loan_reason->toEqual(new Optional())
            ->requested_term_months->toEqual(new Optional())
            ->budgeted_payment_amount->toEqual(new Optional())
            ->requested_payment_frequency->toEqual(new Optional())
            ->loan_type->toEqual(LoanType::assetFinance())
            ->actual_term_months->toBe(60)
            ->actual_balloon->toBe(10000.00)
            ->actual_customer_rate->toBe(9.71)
            ->actual_base_rate->toBe(8.54)
            ->actual_broker_commission_inc_gst->toBe(2200.00)
            ->actual_payment_frequency->toBe(Frequency::monthly()->value)
            ->actual_payment_terms->toBe(PaymentTerm::inArrears()->value)
            ->actual_account_fee->toBe(0.0)
            ->actual_monthly_payments->toBe(1241.71);
    })->group('Calculators', 'AmortisationCalculator');

    it('updates loan details from loan calculator', function () {
        $input = new Input(
            type: AmortisationCalculatorType::ChattelMortgageSSA,
            periods: 60,
            fundingAmount: Money::make(65_000),
            balloonAmount: Money::make(10_000),
            brokerageAmount: Money::make(2_000),
            itcApplicable: false,
            annualInterestRate: 8.54,
            paymentFrequency: PaymentFrequency::Monthly,
            paymentTerm: PaymentTerm::inArrears(),
        );

        $output = app(CalculateStructuredPayments::class)->__invoke($input);

        $data = UpdateLoanData::fromLoanCalculatorActuals($input, $output);

        $loan = Loan::factory()->create([
            'loan_type' => null,
            'actual_term_months' => null,
            'actual_balloon' => null,
            'actual_customer_rate' => null,
            'actual_base_rate' => null,
            'actual_broker_commission_inc_gst' => null,
            'actual_payment_frequency' => null,
            'actual_payment_terms' => null,
            'actual_account_fee' => null,
            'actual_monthly_payments' => null,
        ]);

        $loan->forceFill($data->toArray())->save();

        expect($loan)
            ->loan_type->toBe('Asset Finance')
            ->actual_term_months->toBe(60)
            ->actual_balloon->toBe(10_000.00)
            ->actual_customer_rate->toBe(9.71)
            ->actual_base_rate->toBe(8.54)
            ->actual_broker_commission_inc_gst->toBe(2_200.00)
            ->actual_payment_frequency->toBe('Monthly')
            ->actual_payment_terms->toBe('In Arrears')
            ->actual_account_fee->toBe(0.00)
            ->actual_monthly_payments->toBe(1241.71);
    })->group('Calculators', 'AmortisationCalculator');
});
