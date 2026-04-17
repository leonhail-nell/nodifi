<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Enablement\Data\UpdateLoanDetailsData;
use App\Enablement\Enums\BrokerageMethod;
use App\Enums\Applications\ProductType;
use App\Enums\FinancialMethod;
use App\Enums\GstMethod;
use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Nodifi\Support\FixedPayment;
use App\Nodifi\Support\NormalisePaymentTerm;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use InvalidArgumentException;

class UpdateLoanDetails
{
    public function __invoke(
        Application $application,
        UpdateLoanDetailsData $data,
    ): Loan {
        $loan = $application->loan()->firstOrFail();

        throw_if(
            $loan->isCommercial() !== $data->productType->isForBusinessPurposes(),
            new InvalidArgumentException("Cannot update loan with `for_business_purposes` of `{$loan->finance_for_business_purposes}` to product type of `{$data->productType->value}`"),
        );

        // We fill the product and loan type first as they are required to
        // compute values in the rest of this action.
        $loan->forceFill([
            'product_type' => $data->productType,
            'loan_type' => $data->productType->toLoanType(),
        ]);

        $isSecured = $loan->isSecured();
        $isPersonalLoan = $loan->isConsumer() && $loan->isUnsecured();

        $loan->forceFill([
            'actual_required_loan_amount' => $this->requiredLoanAmount($data, $application),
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
            'is_effective_rate_adjusted' => $this->isEffectiveRateAdjusted($data),
            'actual_broker_commission_inc_gst' => $this->brokerageAmountIncGst($data, $application),
            'brokerage_percentage' => $this->brokeragePercentageIncGst($data, $application),
            'brokerage_method' => $this->brokerageMethod($data)->toFinancialMethod(),
            'brokerage_gst_method' => $this->brokerageMethod($data)->toGstMethod(),
            'itc_applies' => $this->itcApplies($data),
            'actual_payment_frequency' => $data->paymentFrequency->value,
            'actual_payment_terms' => $data->paymentTerms?->value,
            'actual_monthly_payments' => $this
                ->monthlyRepaymentIncludingAccountKeepingFee($loan, $data)
                ->toDecimal(),
            'regular_repayment' => $data->regularRepayment->toDecimal(),
            'is_regular_repayment_adjusted' => $this->isRegularRepaymentAdjusted($data),
            'actual_account_fee' => $data->monthlyAccountFees?->toDecimal(),
            'sale_type' => $isSecured
                ? $data->saleType?->value
                : null,
            'actual_broker_fee' => $data->productType->supportsOriginationFee()
                ? $data->originationFee?->toDecimal()
                : null,
            'origination_fee_financed' => $data->productType->supportsOriginationFee()
                ? ($data->originationFeeFinanced ?: false)
                : false,
            'actual_lender_rebate' => $data->lenderRebate?->toDecimal(),
            'actual_bank_fees' => $data->establishmentFee?->toDecimal(),
            'bank_fees_financed' => $data->establishmentFeeFinanced ?: false,
            'actual_risk_fee' => $data->productType->supportsRiskFee()
                ? $data->riskFee?->toDecimal()
                : null,
            'risk_fee_financed' => $data->productType->supportsRiskFee()
                ? ($data->riskFeeFinanced ?: false)
                : false,
            'actual_ppsr_fee' => $data->productType->supportsPpsrFee()
                ? $data->ppsrFee?->toDecimal()
                : null,
            'ppsr_fee_financed' => $data->productType->supportsPpsrFee()
                ? ($data->ppsrFeeFinanced ?: false)
                : false,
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
            'estimated_settlement' => $data->estimatedSettlement,
            'repayment_type' => $data->productType->supportsRepaymentType()
                ? $data->repaymentType?->value
                : null,
        ])->save();

        $application->update([
            'settlement_date' => $this->settlementDate($data, $application),
        ]);

        $loan->amortisationSchedule()->delete();

        $loan->scheduledPayments()->delete();
        $loan->scheduledPayments()->saveMany($data
            ->scheduledPayments
            ->map->toModel()
        );

        return $loan;
    }

    private function settlementDate(UpdateLoanDetailsData $data, Application $application): ?CarbonInterface
    {
        if ($application->status?->isClosedWon()) {
            return $data->settlementDate ?: Date::today();
        }

        return null;
    }

    private function requiredLoanAmount(UpdateLoanDetailsData $data, Application $application): float
    {
        return $data->productType->isSecured()
            ? $application->purchasesAndPolicies->filter->is_financed->sum->required_loan_amount
            : ($data->requiredLoanAmount?->toFloat() ?: 0);
    }

    private function customerRate(UpdateLoanDetailsData $data): ?float
    {
        return $data->loanRate;
    }

    private function balloonAmount(UpdateLoanDetailsData $data): ?float
    {
        return $data->productType->supportsBalloon()
            ? ($data->balloon->amount->toFloat() ?: null)
            : null;
    }

    private function balloonMethod(UpdateLoanDetailsData $data): FinancialMethod
    {
        return $data->productType->supportsBalloon()
            ? $data->balloon->method
            : FinancialMethod::Dollar;
    }

    private function balloonPercentage(UpdateLoanDetailsData $data): ?float
    {
        return $data->productType->supportsBalloon()
            ? ($data->balloon->asPercent()->toFloat() ?: null)
            : null;
    }

    private function brokerageMethod(UpdateLoanDetailsData $data): BrokerageMethod
    {
        return in_array($data->productType, [
            ProductType::PersonalLoan,
            ProductType::ConsumerLoan,
        ]) && $data->brokerageMethod === BrokerageMethod::ExGstPercentage
            ? BrokerageMethod::ExGstDollar
            : $data->brokerageMethod;
    }

    private function brokerageIncGst(UpdateLoanDetailsData $data, Application $application): FixedPayment
    {
        return FixedPayment::forMethod(
            method: $this->brokerageMethod($data)->toFinancialMethod(),
            amount: $this->brokerageMethod($data)->toGstMethod() === GstMethod::IncGst
                ? $data->brokerageAmountIncGst
                : $data->brokerageAmountExGst->addGst(),
            ofAmount: new Money($this->requiredLoanAmount($data, $application)),
            percentage: $data->brokeragePercentageExGst->multipliedBy(1.1)
        );
    }

    private function brokerageAmountIncGst(UpdateLoanDetailsData $data, Application $application): float
    {
        return $this->brokerageIncGst($data, $application)->amount->toFloat();
    }

    private function brokeragePercentageIncGst(UpdateLoanDetailsData $data, Application $application): float
    {
        return $this->brokerageIncGst($data, $application)->asPercent()->toFloat();
    }

    private function isRegularRepaymentAdjusted(UpdateLoanDetailsData $data): bool
    {
        return (! $data->productType->supportsStructuredPayments()) || $data->isRegularRepaymentAdjusted;
    }

    private function monthlyRepaymentIncludingAccountKeepingFee(Loan $loan, UpdateLoanDetailsData $data): Money
    {
        $regularRepayment = $loan->product_type === ProductType::LeaseNovatedLease
            ? (new Money($data->regularRepayment))->addGst()
            : new Money($data->regularRepayment);

        return $regularRepayment
            ->toRational()
            ->multipliedBy($data->paymentFrequency->annualMultiplier())
            ->dividedBy(Frequency::monthly()->annualMultiplier())
            ->plus(new Money($data->monthlyAccountFees))
            ->toMoney();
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

    private function itcApplies(UpdateLoanDetailsData $data): bool
    {
        return $data->productType === ProductType::ChattelMortgageSSA
            ? $data->itcApplies
            : false;
    }

    private function isEffectiveRateAdjusted(UpdateLoanDetailsData $data): bool
    {
        return $data->productType->isForBusinessPurposes() && $data->isEffectiveRateAdjusted;
    }
}
