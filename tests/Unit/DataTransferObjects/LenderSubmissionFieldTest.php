<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Nodifi\DataTransferObjects\LenderSubmissionFields;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('correctly sets actuals fields from the lender submission fields', function (): void {
    $application = Application::factory()->consumerIndividual()->create();
    $application->loan->update([
        'actual_monthly_payments' => 29000,
        'actual_required_loan_amount' => 35000,
        'actual_payment_frequency' => (string) Frequency::monthly(),
        'actual_term_months' => 60,
        'actual_balloon' => 10000,
        'actual_payment_terms' => (string) PaymentTerm::inArrears(),
        'actual_base_rate' => 6.53,
        'actual_customer_rate' => 9.35,
        'actual_broker_commission_inc_gst' => 1235,
        'actual_bank_fees' => 123,
        'actual_broker_fee' => 990,
        'actual_lender_reference' => 'Sample Reference',
        'actual_partner_split' => 39000,
        'actual_total_amount_financed' => 36113,
        'actual_writing_rate' => 5.99,
    ]);

    tap($application->loan->lender_submission_fields, function (LenderSubmissionFields $fields) {
        expect($fields)
            ->balloon->toFloat()->toBe(10000.0)
            ->brokerCommissionIncGst->toFloat()->toBe(1235.0)
            ->brokerFee->toFloat()->toBe(990.0)
            ->establishmentFee->toFloat()->toBe(123.0)
            ->interestRate->toBe(5.99)
            ->monthlyPayments->toFloat()->toBe(29000.0)
            ->totalAmountFinanced->toFloat()->toBe(36113.0)
            ->paymentTerms->value->toBe('In Arrears')
            ->paymentFrequency->value->toBe('Monthly')
            ->requiredLoanAmount->toFloat()->toBe(35000.0)
            ->termMonths->toBe(60)
            ->termYears()->toBe(5);
    });
});
