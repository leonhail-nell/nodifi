<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use App\Values\Abn;
use App\Values\Acn;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ApplicationForBusinessSummary extends Component
{
    public function __construct(
        private Application $application,
    ) {}

    public function render(): View|Closure|string
    {
        $primaryApplicant = $this->application->primaryBusiness();
        $loan = $this->application->loan;

        return view('components.applications.application-for-business-summary', [
            'applicantName' => $primaryApplicant?->name() ?? 'Applicant Name Not Provided',
            'applicantAbn' => filled($primaryApplicant?->abn_number)
                ? Abn::make($primaryApplicant->abn_number)->formatted
                : '',
            'applicantAcn' => filled($primaryApplicant?->acn_number)
                ? Acn::make($primaryApplicant->acn_number)->formatted
                : '',
            'productType' => $loan?->product_type?->toLabel() ?? '-',
            'lender' => filled($loan?->lender_name) ? $loan->lender_name : '-',
            'loanReference' => $loan->actual_lender_reference ?? '-',
            'financeForBusinessPurposes' => $loan->finance_for_business_purposes ?? '-',
            'loanTerm' => vsprintf('%s %s', [
                $loan?->actual_term_payments ?: '-',
                Frequency::from($loan?->actual_payment_frequency ?: Frequency::monthly()->value)->suffix(),
            ]),
            'balloon' => $loan?->isSecured()
                ? Money::make($loan->actual_balloon)->toDollars()
                : '-',
            'loanRate' => sprintf(
                '%s %%',
                BigDecimal::of($loan->actual_customer_rate ?? 0)->toScale(2, RoundingMode::HALF_UP),
            ),
            'baseRate' => sprintf(
                '%s %%',
                BigDecimal::of($loan->actual_base_rate ?? 0)->toScale(2, RoundingMode::HALF_UP),
            ),
            'brokerageIncGst' => Money::make($loan?->actual_broker_commission_inc_gst)->toDollars(),
            'brokerageExGst' => Money::make($loan?->actual_broker_commission_inc_gst)
                ->removeGst()
                ->toDollars(),
            'brokerageNetPercentage' => sprintf(
                '%s %%',
                $loan?->brokerage_net_percentage ?? '0',
            ),

            'paymentFrequency' => $loan->actual_payment_frequency ?? '-',
            'paymentTerms' => $loan?->isSecured()
                ? ($loan->actual_payment_terms ?? '-')
                : '-',
            'monthlyAccountKeepingFee' => Money::make($loan?->actual_account_fee)->toDollars(),
            'regularMonthlyPayment' => Money::make($loan?->actual_monthly_payments)->toDollars(),
            'totalAmountFinanced' => $loan?->isUnsecured()
                ? Money::make($loan->actual_total_amount_financed)->toDollars()
                : '-',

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
