<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\Responses\FundingInsuranceData;
use App\Enums\LoanTerm;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\SaleType;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

class UpdateLoanDetails
{
    public function __invoke(
        Loan $loan,
        ?string $lender,
        ?string $loanReference,
        ?LoanTerm $loanTerm,
        ?Money $balloon,
        ?float $loanRate,
        ?float $baseRate,
        Money $brokerage,
        ?Frequency $paymentFrequency,
        ?PaymentTerm $paymentTerms,
        Money $monthlyRepayment,
        Money $monthlyAccountFees,
        ?SaleType $saleType,
        ?FundingInsuranceData $fundingInsurance,
        Money $payoutQuote,
        ?CarbonInterface $payoutQuoteExpiry,
        Money $actualPayoutAmount,
        ?string $lenderNotes,
    ): Loan {
        $requestData = [
            'actual_lender_id' => $lender,
            'actual_lender_reference' => $loanReference,
            'actual_term_months' => $loanTerm?->value,
            'actual_balloon' => $balloon?->toDecimal(),
            'actual_customer_rate' => $loanRate,
            'actual_base_rate' => $baseRate,
            'actual_broker_commission_inc_gst' => $brokerage->toDecimal(),
            'actual_payment_frequency' => $paymentFrequency?->value,
            'actual_payment_terms' => $paymentTerms?->value,
            'actual_monthly_payments' => $monthlyRepayment->toDecimal(),
            'actual_account_fee' => $monthlyAccountFees->toDecimal(),
            'sale_type' => $saleType?->value,
            'actual_broker_fee' => $fundingInsurance->originationFee->toDecimal(),
            'origination_fee_financed' => $fundingInsurance->originationFeeFinanced,
            'actual_lender_rebate' => $fundingInsurance->lenderRebate->toDecimal(),
            'actual_bank_fees' => $fundingInsurance->establishmentFee->toDecimal(),
            'bank_fees_financed' => $fundingInsurance->establishmentFeeFinanced,
            'actual_risk_fee' => $fundingInsurance->riskFee->toDecimal(),
            'risk_fee_financed' => $fundingInsurance->riskFeeFinanced,
            'actual_ppsr_fee' => $fundingInsurance->ppsrFee->toDecimal(),
            'ppsr_fee_financed' => $fundingInsurance->ppsrFeeFinanced,
            'actual_other_bank_fees' => $fundingInsurance->otherBankFees->toDecimal(),
            'other_bank_fees_financed' => $fundingInsurance->otherBankFeesFinanced,
            'payout_quote' => $payoutQuote->toDecimal(),
            'payout_expiry' => $payoutQuoteExpiry,
            'actual_payout_amount' => $actualPayoutAmount->toDecimal(),
            'submission_comments' => $lenderNotes,
        ];

        $loan->forceFill(collect($requestData)->reject(fn ($data) => is_null($data))->toArray())->save();

        return $loan->fresh();
    }
}
