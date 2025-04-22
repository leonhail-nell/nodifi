<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Models\Application\Part;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Closure;
use Illuminate\Contracts\View\View;

class ApplicationForIndividualSummary extends BaseLoanDetailsSummary
{
    public function render(): View|Closure|string
    {
        $loan = $this->application->loan;

        $keyPeople = $this->application
            ->loan
            ?->childParts
            ->filter->isPeople()
            ->values() ?: collect();

        return view('components.applications.application-for-individual-summary', [
            'keyPeople' => $keyPeople->map(fn (Part $part) => (object) [
                'role' => $part->kind->name ?? '-',
                'name' => $part->child->display_name ?? '-',
                'phone' => $part->child->mobile_phone
                    ?? $part->child->other_phone
                    ?? '-',
                'email' => $part->child->email ?? '-',
            ]),
            'productType' => $loan?->product_type?->toLabel() ?? '-',
            'lender' => filled($loan?->lender_name) ? $loan->lender_name : '-',
            'loanReference' => $loan->actual_lender_reference ?? '-',
            'financeForBusinessPurposes' => $loan->finance_for_business_purposes ?? '-',
            'loanTerm' => $this->loanTerm(),
            'supportsBalloon' => $loan?->product_type === ProductType::ConsumerLoan,
            'netBalloon' => $loan?->balloon->formatted() ?: '-',
            'customerRate' => sprintf(
                '%s %%',
                BigDecimal::of($loan->actual_customer_rate ?? 0)->toScale(2, RoundingMode::HALF_UP),
            ),
            'baseRate' => sprintf(
                '%s %%',
                BigDecimal::of($loan->actual_base_rate ?? 0)->toScale(2, RoundingMode::HALF_UP),
            ),
            'brokerageExGst' => $loan?->brokerage_ex_gst->formatted(false) ?: '-',
            'brokerageIncGst' => $loan?->brokerage_inc_gst->formatted(false) ?: '-',
            'estimatedSettlement' => $this->application->settlement_date?->format('d/m/Y') ?: '-',
            'estimatedMaturity' => $loan?->maturity_date?->format('d/m/Y') ?: '-',
            'paymentFrequency' => $loan->actual_payment_frequency ?? '-',
            'paymentTerms' => $loan?->actual_payment_terms ?: '-',
            'monthlyAccountKeepingFee' => Money::make($loan?->actual_account_fee)->toDollars(),
            'regularMonthlyPayment' => Money::make($loan?->actual_monthly_payments)->toDollars(),
            'regularRepaymentExAkf' => $this->amortisation()?->regularPayment->toDollars() ?? '-',
            'totalRepayments' => $this->amortisation()?->totalRepayments->toDollars() ?? '-',
            'totalAmountFinanced' => Money::make($loan?->actual_total_amount_financed)->toDollars(),
            'showPolicyFields' => $loan?->isPolicyProductType() ?: false,
            'saleType' => $loan?->sale_type,
            'purchasePrice' => $this->application->purchase_price->toDollars(),
            'deposit' => $this->application->purchase_deposit->toDollars(),
            'tradeInAmount' => $this->application->purchase_trade_in_amount->toDollars(),
            'payoutAmount' => $this->application->purchase_payout_amount->toDollars(),
            'financedPolicies' => $this->application->financed_policies_amount->toDollars(),
            'requiredLoanAmount' => Money::make($loan?->actual_required_loan_amount)->toDollars(),
            'upfrontPolicies' => $this->application->upfront_policies_amount->toDollars(),

            'structuredPayments' => $this->formatStructuredPayments($loan?->scheduledPayments ?: collect()),

            'establishmentFee' => Money::make($loan?->actual_bank_fees)->toDollars(),
            'establishmentFeeFinanced' => YesNo::fromBooleanValue($loan?->bank_fees_financed)?->value ?: '-',
            'originationFee' => Money::make($loan?->actual_broker_fee)->toDollars(),
            'originationFeeFinanced' => YesNo::fromBooleanValue($loan?->origination_fee_financed)?->value ?: '-',
            'riskFee' => Money::make($loan?->actual_risk_fee)->toDollars(),
            'riskFeeFinanced' => YesNo::fromBooleanValue($loan?->risk_fee_financed)?->value ?: '-',
            'ppsrFee' => Money::make($loan?->actual_ppsr_fee)->toDollars(),
            'ppsrFeeFinanced' => YesNo::fromBooleanValue($loan?->ppsr_fee_financed)?->value ?: '-',
            'otherBankFees' => Money::make($loan?->actual_other_bank_fees)->toDollars(),
            'otherBankFeesFinanced' => YesNo::fromBooleanValue($loan?->other_bank_fees_financed)?->value ?: '-',
            'lenderRebate' => Money::make($loan?->actual_lender_rebate)->toDollars(),

            'totalFinancedFees' => $loan?->total_financed_fees->toDollars() ?: '-',
            'totalBankFees' => $loan?->total_bank_fees->toDollars() ?: '-',
            'totalUpfrontFees' => $loan?->total_upfront_fees->toDollars() ?: '-',
            'isSecured' => $loan?->isSecured() ?: false,
        ]);
    }
}
