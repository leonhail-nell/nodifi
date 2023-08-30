<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\KindData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;

class LoanData extends Data
{
    public function __construct(
        public int $id,
        public ?KindData $kind,
        public MoneyData $purchasePrice,
        public ?LenderData $lender,
        public string $lenderReference,
        public MoneyData $actualMonthlyPayments,
        public MoneyData $actualBalloon,
        public MoneyData $actualBrokerCommission,
        public bool $financeForBusiness,
        public ?LoanType $loanType,
        public ?string $actualTermMonths,
        public ?string $actualCustomerRate,
        public ?string $actualBaseRate,
        public MoneyData $actualBrokerFee,
        public ?Frequency $actualPaymentFrequency,
        public string $actualPaymentTerms,
        public MoneyData $actualAccountFee,
        public ?SaleType $saleType,
        public MoneyData $actualTotalAmountFinanced,
        public MoneyData $cashDeposit,
        public MoneyData $tradeInAmount,
        public MoneyData $payoutAmount,
        public MoneyData $requiredLoanAmount,
        public MoneyData $originationFee,
        public MoneyData $establishmentFee,
        public MoneyData $riskFee,
        public MoneyData $ppsrFee,
        public MoneyData $totalBankFees,
        public string $personalLoanReason,
    ) {
    }

    public static function fromLoan(Loan $loan): LoanData
    {
        return new self(
            $loan->id,
            KindData::tryFrom($loan->kind),
            MoneyData::from($loan->sum_purchase_price),
            LenderData::tryFrom($loan->actualLender),
            $loan->actual_lender_reference ?: '',
            MoneyData::from($loan->actual_monthly_payments),
            MoneyData::from($loan->actual_balloon),
            MoneyData::from($loan->actual_broker_commission),
            YesNo::tryFrom($loan->finance_for_business_purposes ?: YesNo::No->value)->toBoolean(),
            LoanType::tryFrom($loan->loan_type),
            $loan->actual_term_months ? sprintf('%s months', $loan->actual_term_months) : null,
            $loan->actual_customer_rate ? sprintf('%.2f%%', $loan->actual_customer_rate) : null,
            $loan->actual_base_rate ? sprintf('%.2f%%', $loan->actual_base_rate) : null,
            MoneyData::from($loan->actual_broker_fee),
            Frequency::tryFrom($loan->actual_payment_frequency),
            $loan->actual_payment_terms ?: '',
            MoneyData::from($loan->actual_account_fee),
            SaleType::tryFrom($loan->sale_type),
            MoneyData::from($loan->actual_total_amount_financed),
            MoneyData::from($loan->application->purchases->sum('cash_deposit')),
            MoneyData::from($loan->application->purchases->sum('trade_in_amount')),
            MoneyData::from($loan->application->purchases->sum('payout_amount')),
            MoneyData::from($loan->application->purchases->sum('required_loan_amount')),
            MoneyData::from($loan->actual_broker_fee),
            MoneyData::from($loan->actual_bank_fees),
            MoneyData::from($loan->actual_risk_fee),
            MoneyData::from($loan->actual_ppsr_fee),
            MoneyData::from(
                Money::make($loan->actual_bank_fees)
                    ->plus(Money::make($loan->actual_ppsr_fee))
                    ->plus(Money::make($loan->actual_risk_fee))
                    ->toFloat()
            ),
            $loan->personal_loan_reason ?: '',
        );
    }
}
