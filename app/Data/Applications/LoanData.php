<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Data\Data;
use App\Data\KindData;
use App\Data\LenderData;
use App\Data\MoneyData;
use App\Enums\YesNo;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class LoanData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $kind,
        public MoneyData $purchasePrice,
        public ?LenderData $lender,
        public string $lenderReference,
        public MoneyData $actualMonthlyPayments,
        public MoneyData $actualBalloon,
        public MoneyData $totalCommissions,
        public MoneyData $actualBrokerCommission,
        public bool $financeForBusiness,
        public ?LoanType $loanType,
        public ?int $actualTermMonths,
        public ?float $actualCustomerRate,
        public ?float $actualBaseRate,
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
        public ?PersonalLoanReason $personalLoanReason,
        public MoneyData $payoutQuote,
        public ?DateTimeImmutable $payoutExpiry,
        public MoneyData $actualPayoutAmount,
        public MoneyData $actualOtherBankFees,
        public bool $originationFeeFinanced,
        public bool $riskFeeFinanced,
        public bool $ppsrFeeFinanced,
        public bool $otherBankFeesFinanced,
        public bool $bankFeesFinanced,
        public MoneyData $actualLenderRebate,
        public MoneyData $totalFinancedFees,
        public MoneyData $totalUpfrontFees,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        $purchases = $loan->application->purchases()->get();

        $totalCommissions = $loan->total_commissions;
        $paymentAndPayoutAmount = Money::make($purchases->sum('purchase_price'))->plus(Money::make($purchases->sum('payout_amount')))->toFloat();
        $depositAndTradeInAmount = Money::make($purchases->sum('cash_deposit'))->plus(Money::make($purchases->sum('trade_in_amount')))->toFloat();
        $requiredLoanAmount = $loan->actual_required_loan_amount ?: Money::make($paymentAndPayoutAmount)->minus(Money::make($depositAndTradeInAmount))->toFloat();
        $totalAmountFinanced = Money::make($requiredLoanAmount)->plus(Money::make($loan->actual_broker_fee))->plus(Money::make($loan->actual_bank_fees))->plus(Money::make($loan->actual_risk_fee))->plus(Money::make($loan->actual_ppsr_fee))->toFloat();
        $totalBankFees = Money::make($loan->actual_bank_fees)->plus(Money::make($loan->actual_ppsr_fee))->plus(Money::make($loan->actual_risk_fee))->toFloat();

        return new static(
            $loan->id,
            KindData::tryFrom($loan->kind),
            MoneyData::from($purchases->sum('purchase_price')),
            LenderData::tryFrom($loan->actualLender),
            $loan->actual_lender_reference ?: '',
            MoneyData::from($loan->actual_monthly_payments),
            MoneyData::from($loan->actual_balloon),
            MoneyData::from($totalCommissions),
            MoneyData::from($loan->actual_broker_commission_inc_gst),
            YesNo::tryFrom($loan->finance_for_business_purposes ?: YesNo::No->value)->toBoolean(),
            LoanType::tryFrom($loan->loan_type),
            $loan->actual_term_months ? $loan->actual_term_months : null,
            $loan->actual_customer_rate ?: null,
            $loan->actual_base_rate ?: null,
            MoneyData::from($loan->actual_broker_fee),
            Frequency::tryFrom($loan->actual_payment_frequency),
            $loan->actual_payment_terms ?: '',
            MoneyData::from($loan->actual_account_fee),
            SaleType::tryFrom($loan->sale_type),
            MoneyData::from($totalAmountFinanced),
            MoneyData::from($purchases->sum('cash_deposit')),
            MoneyData::from($purchases->sum('trade_in_amount')),
            MoneyData::from($purchases->sum('payout_amount')),
            MoneyData::from($requiredLoanAmount),
            MoneyData::from($loan->actual_broker_fee),
            MoneyData::from($loan->actual_bank_fees),
            MoneyData::from($loan->actual_risk_fee),
            MoneyData::from($loan->actual_ppsr_fee),
            MoneyData::from($totalBankFees),
            PersonalLoanReason::tryFrom($loan->personal_loan_reason),
            MoneyData::from($loan->payout_quote),
            $loan->payout_expiry ?: null,
            MoneyData::from($loan->actual_payout_amount),
            MoneyData::from($loan->actual_other_bank_fees),
            $loan->origination_fee_financed,
            $loan->risk_fee_financed,
            $loan->ppsr_fee_financed,
            $loan->other_bank_fees_financed,
            $loan->bank_fees_financed,
            MoneyData::from($loan->actual_lender_rebate),
            MoneyData::from($loan->total_financed_fees),
            MoneyData::from($loan->total_upfront_fees),
        );
    }
}
