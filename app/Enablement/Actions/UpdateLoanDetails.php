<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Enablement\Data\Responses\PayoutData;
use App\Enums\LoanTerm;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;

class UpdateLoanDetails
{
    public function __invoke(
        Loan $loan,
        ?Money $requiredLoanAmount,
        ?Lender $lender,
        ?string $otherLenderName,
        ?string $loanReference,
        ?LoanTerm $loanTerm,
        ?Money $balloon,
        ?float $loanRate,
        ?float $baseRate,
        ?Money $brokerage,
        ?Frequency $paymentFrequency,
        ?PaymentTerm $paymentTerms,
        ?Money $monthlyRepayment,
        ?Money $monthlyAccountFees,
        ?SaleType $saleType,
        ?FundingInsuranceData $fundingInsurance,
        ?PayoutData $payout,
        ?PersonalLoanReason $personalLoanReason,
        ?string $lenderNotes,
    ): Loan {
        $isSecured = $loan->isSecured();
        $isPersonalLoan = $loan->isConsumer() && $loan->isUnsecured();

        $loan->forceFill([
            'actual_required_loan_amount' => $isSecured
                ? $loan->actual_required_loan_amount
                : $requiredLoanAmount?->toDecimal(),
            'actual_lender_id' => $lender?->id,
            'other_lender_name' => ($lender?->isOtherLender() ?: false)
                ? $otherLenderName
                : null,
            'actual_lender_reference' => $loanReference,
            'actual_term_months' => $loanTerm?->value,
            'actual_balloon' => $isSecured
                ? $balloon?->toDecimal()
                : null,
            'actual_customer_rate' => $loanRate,
            'actual_base_rate' => $baseRate,
            'actual_broker_commission_inc_gst' => $brokerage?->toDecimal(),
            'actual_payment_frequency' => $paymentFrequency?->value,
            'actual_payment_terms' => $isSecured
                ? $paymentTerms?->value
                : null,
            'actual_monthly_payments' => $monthlyRepayment?->toDecimal(),
            'actual_account_fee' => $monthlyAccountFees?->toDecimal(),
            'sale_type' => $isSecured
                ? $saleType?->value
                : null,
            'actual_broker_fee' => $fundingInsurance?->originationFee->toDecimal(),
            'origination_fee_financed' => $fundingInsurance?->originationFeeFinanced ?: false,
            'actual_lender_rebate' => $fundingInsurance?->lenderRebate->toDecimal(),
            'actual_bank_fees' => $fundingInsurance?->establishmentFee->toDecimal(),
            'bank_fees_financed' => $fundingInsurance?->establishmentFeeFinanced ?: false,
            'actual_risk_fee' => $fundingInsurance?->riskFee->toDecimal(),
            'risk_fee_financed' => $fundingInsurance?->riskFeeFinanced ?: false,
            'actual_ppsr_fee' => $fundingInsurance?->ppsrFee->toDecimal(),
            'ppsr_fee_financed' => $fundingInsurance?->ppsrFeeFinanced ?: false,
            'actual_other_bank_fees' => $fundingInsurance?->otherBankFees->toDecimal(),
            'other_bank_fees_financed' => $fundingInsurance?->otherBankFeesFinanced ?: false,
            'payout_quote' => $payout?->payoutQuote?->toDecimal(),
            'payout_expiry' => $payout?->payoutExpiry,
            'actual_payout_amount' => $payout?->actualPayoutAmount?->toDecimal(),
            'personal_loan_reason' => $isPersonalLoan
                ? $personalLoanReason?->value
                : null,
            'submission_comments' => $lenderNotes,
        ])->save();

        $loan->application?->update([
            'actual_early_payout_date' => $payout?->actualPayoutDate,
        ]);

        return $loan->fresh();
    }
}
