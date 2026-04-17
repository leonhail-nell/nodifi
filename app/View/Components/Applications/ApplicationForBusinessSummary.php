<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Enums\Applications\ProductType;
use App\Enums\YesNo;
use App\Models\Application\Part;
use App\Nodifi\Money\Money;
use App\Values\Abn;
use App\Values\Acn;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use RuntimeException;

class ApplicationForBusinessSummary extends BaseLoanDetailsSummary
{
    public function render(): View|Closure|string
    {
        $primaryApplicant = $this->application->primaryBusiness();
        $applicantName = ($this->application->primaryBusiness()?->name() ?? $this->application->primaryApplicant()?->name()) ?: 'Unknown Applicant';
        $loan = $this->application->loan;
        $keyPeople = $this->application
            ->loan
            ?->childParts
            ->filter->isPeople()
            ->values() ?: collect();
        $businessGuarantors = $this->application
            ->loan?->childParts
            ->filter->isBusiness()
            ->values() ?: collect();
        $isCommercialIndividual = $this->application->isCommercialIndividual();

        return view('components.applications.application-for-business-summary', [
            'applicantName' => $applicantName,
            'applicantAbn' => filled($primaryApplicant?->abn_number)
                ? Abn::make($primaryApplicant->abn_number)->formatted
                : '',
            'applicantAcn' => filled($primaryApplicant?->acn_number)
                ? Acn::make($primaryApplicant->acn_number)->formatted
                : '',

            'displayKeyPeople' => $keyPeople->isNotEmpty() && $isCommercialIndividual,
            'keyPeople' => $keyPeople->map(fn (Part $part) => (object) [
                'role' => $part->kind->name ?? '-',
                'name' => $part->child->display_name ?? '-',
                'phone' => $part->child->mobile_phone
                    ?? $part->child->other_phone
                    ?? '-',
                'email' => $part->child->email ?? '-',
            ]),
            'displayBusinessGuarantors' => $businessGuarantors->isNotEmpty() && $isCommercialIndividual,
            'businessGuarantors' => $businessGuarantors->map(fn (Part $part) => (object) [
                'name' => $part->child->display_name ?? '-',
            ]),

            'loanSpecificDetails' => $loan?->product_type ? $this->loanSpecificDetails($loan->product_type) : collect(),

            'paymentDetails' => $loan?->product_type ? $this->paymentDetails($loan->product_type) : collect(),

            'brokerageNetPercentage' => sprintf(
                '%s %%',
                $loan->brokerage_net_percentage ?? '0',
            ),
            'structuredPayments' => $this->formatStructuredPayments($loan?->scheduledPayments ?: collect()),
            'showPolicyFields' => $loan?->isPolicyProductType() ?: false,
            'saleType' => $loan?->sale_type,
            'purchasePrice' => $this->application->purchase_price->toDollars(),
            'deposit' => $this->application->purchase_deposit->toDollars(),
            'tradeInAmount' => $this->application->purchase_trade_in_amount->toDollars(),
            'payoutAmount' => $this->application->purchase_payout_amount->toDollars(),
            'financedPolicies' => $this->application->financed_policies_amount->toDollars(),
            'requiredLoanAmount' => Money::make($loan?->actual_required_loan_amount)->toDollars(),
            'upfrontPolicies' => $this->application->upfront_policies_amount->toDollars(),

            'establishmentFee' => Money::make($loan?->actual_bank_fees)->toDollars(),
            'establishmentFeeFinanced' => YesNo::fromBooleanValue($loan?->bank_fees_financed)?->value ?: '-',
            'supportsOriginationFee' => $this->application->loanOrFail()->product_type?->supportsOriginationFee() ?? false,
            'originationFee' => Money::make($loan?->actual_broker_fee)->toDollars(),
            'originationFeeFinanced' => YesNo::fromBooleanValue($loan?->origination_fee_financed)?->value ?: '-',
            'supportsRiskFee' => $this->application->loanOrFail()->product_type?->supportsRiskFee() ?? false,
            'riskFee' => Money::make($loan?->actual_risk_fee)->toDollars(),
            'riskFeeFinanced' => YesNo::fromBooleanValue($loan?->risk_fee_financed)?->value ?: '-',
            'supportsPpsrFee' => $this->application->loanOrFail()->product_type?->supportsPpsrFee() ?? false,
            'ppsrFee' => Money::make($loan?->actual_ppsr_fee)->toDollars(),
            'ppsrFeeFinanced' => YesNo::fromBooleanValue($loan?->ppsr_fee_financed)?->value ?: '-',
            'otherBankFees' => Money::make($loan?->actual_other_bank_fees)->toDollars(),
            'otherBankFeesFinanced' => YesNo::fromBooleanValue($loan?->other_bank_fees_financed)?->value ?: '-',
            'lenderRebate' => Money::make($loan?->actual_lender_rebate)->toDollars(),

            'totalFinancedFees' => $loan?->total_financed_fees->toDollars() ?: '-',
            'totalBankFees' => $loan?->total_bank_fees->toDollars() ?: '-',
            'totalUpfrontFees' => $loan?->total_upfront_fees->toDollars() ?: '-',
            'isSecured' => $loan?->isSecured() ?: false,

            'hasRepaymentSummary' => $loan?->product_type === ProductType::LeaseNovatedLease,
            'totalBalancePayable' => $this->amortisation()?->totalBalancePayable->toDollars(),
            'claimableGst' => $this->amortisation()?->claimableGst->toDollars(),
            'totalAmountFinancedExBrokerage' => $this->amountFinancedExBrokerage(),
            'netBrokerage' => $this->brokerageExGst(),
            'totalAmountFinancedIncBrokerage' => $this->amountFinancedIncBrokerage(),
            'baseInterestRate' => $this->wholesaleRate(),
            'effectiveRate' => $this->effectiveRate(),
            'repaymentExGst' => $this->amortisation()?->repaymentExGst->toDollars(),
            'repaymentGstAmount' => $this->amortisation()?->repaymentGstAmount->toDollars(),
            'repaymentTotalIncGst' => $this->amortisation()?->repaymentTotalIncGst->toDollars(),
            'luxuryCarTax' => $this->amortisation()?->luxuryCarTax->toDollars(),
            'nonClaimableGst' => $this->amortisation()?->nonClaimableGst->toDollars(),
            'gstAmount' => $this->amortisation()?->gstAmount->toDollars(),
        ]);
    }

    private function loanSpecificDetails(ProductType $productType): Collection
    {
        return match ($productType) {
            ProductType::ChattelMortgageSSA => $this->chattelMortgageSSALoanSpecificDetails(),
            ProductType::InvestmentCommercialProperty => $this->investmentCommercialPropertyLoanSpecificDetails(),
            ProductType::LeaseNovatedLease => $this->leaseNovatedLeaseLoanSpecificDetails(),
            ProductType::RentalOperatingLease => $this->rentalOperatingLeaseLoanSpecificDetails(),
            ProductType::InsurancePremiumFunding => $this->insurancePremiumFundingLoanSpecificDetails(),
            ProductType::BusinessFunding => $this->businessFundingLoanSpecificDetails(),
            ProductType::ConsumerLoan, ProductType::PersonalLoan => throw new RuntimeException('Not supported on Business applications'),
        };
    }

    private function chattelMortgageSSALoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Amount Financed Ex Brokerage', $this->amountFinancedExBrokerage()),
            new Detail('Amount Financed Inc Brokerage', $this->amountFinancedIncBrokerage()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Net Balloon', $this->netBalloon()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('ITC Applies', $this->itcApplies()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function leaseNovatedLeaseLoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Total Amount Financed', $this->totalAmountFinanced()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('GST Free Amount', $this->gstFreeAmount()),
            new Detail('Is Car Loan', $this->isCarLoan()),
            new Detail('LCT Applies', $this->lctApplies()),
            new Detail('Fuel Efficient', $this->fuelEfficient()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Net Balloon', $this->netBalloon()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function rentalOperatingLeaseLoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Total Amount Financed', $this->totalAmountFinanced()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('Is GST Exempt', $this->isGstExempt()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Net Balloon', $this->netBalloon()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function insurancePremiumFundingLoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Total Amount Financed', $this->totalAmountFinanced()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function businessFundingLoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Total Amount Financed', $this->totalAmountFinanced()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function investmentCommercialPropertyLoanSpecificDetails(): Collection
    {
        return collect([
            new Detail('Product Type', $this->productType()),
            new Detail('Lender', $this->lender()),
            new Detail('Loan Reference', $this->loanReference()),
            new Detail('Finance For Business Purposes', $this->financeForBusinessPurposes()),
            new Detail('Amount Financed Ex Brokerage', $this->amountFinancedExBrokerage()),
            new Detail('Amount Financed Inc Brokerage', $this->amountFinancedIncBrokerage()),
            new Detail('Loan Term', $this->loanTerm()),
            new Detail('Wholesale Rate', $this->wholesaleRate()),
            new Detail('Effective Rate', $this->effectiveRate()),
            new Detail('Repayment Type', $this->repaymentType()),
            new Detail('Brokerage (Inc GST)', $this->brokerageIncGst()),
            new Detail('Brokerage (Ex GST)', $this->brokerageExGst()),
            new Detail('Estimated Settlement', $this->estimatedSettlement()),
            new Detail('Estimated Maturity', $this->estimatedMaturity()),
        ]);
    }

    private function paymentDetails(ProductType $productType): Collection
    {
        return match ($productType) {
            ProductType::ChattelMortgageSSA,
            ProductType::InvestmentCommercialProperty => $this->chattelMortgageSSAPaymentDetails(),
            ProductType::LeaseNovatedLease,
            ProductType::BusinessFunding,
            ProductType::InsurancePremiumFunding,
            ProductType::RentalOperatingLease => $this->standardPaymentDetails(),
            ProductType::ConsumerLoan, ProductType::PersonalLoan => throw new RuntimeException('Not supported on Business applications'),
        };
    }

    private function chattelMortgageSSAPaymentDetails(): Collection
    {
        return collect([
            ...$this->standardPaymentDetails()->toArray(),
            new Detail('Total Interest Payable', $this->totalInterestPayable()),
        ]);
    }

    private function standardPaymentDetails(): Collection
    {
        return collect([
            new Detail('Payment Frequency', $this->paymentFrequency()),
            new Detail('Payment Terms', $this->paymentTerms()),
            new Detail('Regular Repayment (exAFK)', $this->regularRepaymentExAkf(), '/'.$this->paymentFrequency()),
            new Detail('Monthly Account Keeping Fee (AKF)', $this->monthlyAccountKeepingFee()),
            new Detail('Regular Monthly Payment (Inc AKF)', $this->regularMonthlyPaymentIncAkf()),
            new Detail('Total Repayments', $this->totalRepayments()),
        ]);
    }
}
