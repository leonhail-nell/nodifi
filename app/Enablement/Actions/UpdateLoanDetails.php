<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Calculators\Events\ApplicationCalculatorWasUpdated;
use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\NormalisePaymentTerm;
use Illuminate\Support\Facades\Event;

class UpdateLoanDetails
{
    public function __invoke(
        Application $application,
        UpdateLoanDetailsData $data,
    ): Loan {
        $loan = $application->loan()->firstOrFail();

        // We fill the product and loan type first as they are required to
        // compute values in the rest of this action.
        $loan->forceFill([
            'product_type' => $data->productType,
            'loan_type' => $data->productType->toLoanType(),
        ]);

        $isSecured = $loan->isSecured();
        $isPersonalLoan = $loan->isConsumer() && $loan->isUnsecured();

        $loan->forceFill([
            'actual_required_loan_amount' => $isSecured
                ? $loan->application?->purchases()->sum('required_loan_amount')
                : $data->requiredLoanAmount?->toDecimal(),
            'actual_lender_id' => $data->lender?->id,
            'other_lender_name' => ($data->lender?->isOtherLender() ?: false)
                ? $data->otherLender
                : null,
            'actual_lender_reference' => $data->loanReference,
            'actual_term_months' => NormalisePaymentTerm::fromPayments(
                $data->paymentFrequency,
                $data->paymentTerm,
            )->numberOfMonthsInclusive(),
            'actual_term_payments' => $data->paymentTerm,
            'actual_balloon' => $this->balloonAmount($data),
            'balloon_percentage' => $this->balloonPercentage($data),
            'balloon_method' => $this->balloonMethod($data),
            'actual_customer_rate' => $this->customerRate($data),
            'actual_base_rate' => $data->baseRate,
            'actual_broker_commission_inc_gst' => $data->brokerage?->toDecimal(),
            'actual_payment_frequency' => $data->paymentFrequency->value,
            'actual_payment_terms' => $isSecured
                ? $data->paymentTerms?->value
                : null,
            'actual_monthly_payments' => $data->monthlyRepayment?->toDecimal(),
            'actual_account_fee' => $data->monthlyAccountFees?->toDecimal(),
            'sale_type' => $isSecured
                ? $data->saleType?->value
                : null,
            'actual_broker_fee' => $data->originationFee?->toDecimal(),
            'origination_fee_financed' => $data->originationFeeFinanced ?: false,
            'actual_lender_rebate' => $data->lenderRebate?->toDecimal(),
            'actual_bank_fees' => $data->establishmentFee?->toDecimal(),
            'bank_fees_financed' => $data->establishmentFeeFinanced ?: false,
            'actual_risk_fee' => $data->riskFee?->toDecimal(),
            'risk_fee_financed' => $data->riskFeeFinanced ?: false,
            'actual_ppsr_fee' => $data->ppsrFee?->toDecimal(),
            'ppsr_fee_financed' => $data->ppsrFeeFinanced ?: false,
            'actual_other_bank_fees' => $data->otherBankFees?->toDecimal(),
            'other_bank_fees_financed' => $data->otherBankFeesFinanced ?: false,
            'personal_loan_reason' => $isPersonalLoan
                ? $data->personalLoanReason?->value
                : null,
            'submission_comments' => $data->lenderNotes,
            'is_gst_exempt' => $this->isGstExempt($loan, $data),
            'gst_free_amount' => $this->gstFreeAmount($loan, $data),
            'is_car_loan' => $this->isCarLoan($loan, $data),
            'lct_applies' => $this->lctApplies($loan, $data),
            'is_fuel_efficient' => $this->isFuelEfficient($loan, $data),
        ])->save();

        $loan->application?->update([
            'settlement_date' => $data->settlementDate,
        ]);

        $this->updateRelatedLoanCalculator($loan->refresh());

        return $loan;
    }

    private function customerRate(UpdateLoanDetailsData $data): ?float
    {
        return $data->loanRate;
    }

    private function balloonAmount(UpdateLoanDetailsData $data): ?float
    {
        return ! in_array($data->productType, [
            ProductType::PersonalLoan,
            ProductType::BusinessFunding,
        ])
            ? ($data->balloon->amount->toFloat() ?: null)
            : null;
    }

    private function balloonMethod(UpdateLoanDetailsData $data): FinancialMethod
    {
        return ! in_array($data->productType, [
            ProductType::PersonalLoan,
            ProductType::BusinessFunding,
        ])
            ? $data->balloon->method
            : FinancialMethod::Dollar;
    }

    private function balloonPercentage(UpdateLoanDetailsData $data): ?float
    {
        return ! in_array($data->productType, [
            ProductType::PersonalLoan,
            ProductType::BusinessFunding,
        ])
            ? ($data->balloon->asPercent()->toFloat() ?: null)
            : null;
    }

    private function updateRelatedLoanCalculator(Loan $loan): void
    {
        $calculator = $loan->application?->calculators()->amortisationSchedule()->forLoan()->first();

        if (is_null($calculator)) {
            return;
        }

        Event::dispatch(new ApplicationCalculatorWasUpdated($calculator));
    }

    private function isGstExempt(Loan $loan, UpdateLoanDetailsData $data): bool
    {
        return $loan->product_type === ProductType::RentalOperatingLease
            ? $data->isGstExempt
            : false;
    }

    private function gstFreeAmount(Loan $loan, UpdateLoanDetailsData $data): Money
    {
        if (in_array($loan->product_type, [
            ProductType::RentalOperatingLease,
            ProductType::LeaseNovatedLease,
        ])) {
            return $data->gstFreeAmount;
        }

        return new Money(0);
    }

    private function isCarLoan(Loan $loan, UpdateLoanDetailsData $data): bool
    {
        return $loan->product_type === ProductType::LeaseNovatedLease
            ? $data->isCarLoan
            : false;
    }

    private function lctApplies(Loan $loan, UpdateLoanDetailsData $data): bool
    {
        return $loan->product_type === ProductType::LeaseNovatedLease && $data->isCarLoan
            ? $data->lctApplies
            : false;
    }

    private function isFuelEfficient(Loan $loan, UpdateLoanDetailsData $data): bool
    {
        return $loan->product_type === ProductType::LeaseNovatedLease && $data->isCarLoan
            ? $data->isFuelEfficient
            : false;
    }
}
