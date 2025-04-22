<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Output;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ScheduledPayment;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\View\Component;
use Throwable;

abstract class BaseLoanDetailsSummary extends Component
{
    public function __construct(
        protected readonly CalculateStructuredPayments $calculate,
        protected readonly Application $application,
    ) {}

    protected function amortisation(): ?Output
    {
        return ! $this->application->loan?->product_type?->supportsStructuredPayments() ? null : rescue(
            callback: fn () => $this->calculate->__invoke(
                input: AmortisationFormData::fromApplication($this->application)->toInput(),
                schedule: $this->application->loan->amortisationSchedule,
            ),
            report: fn (Throwable $ex) => Log::warning('Failed to amortise loan when running calculations on loan details.', [
                'exception' => $ex,
            ]),
        );
    }

    protected function loanTerm(): string
    {
        $frequency = Frequency::from($this->application->loan?->actual_payment_frequency ?: Frequency::monthly()->value);

        $value = vsprintf('%s %s', [
            $this->application->loan?->actual_term_payments ?: '-',
            $frequency->suffix(),
        ]);

        if (! in_array($frequency->value, [Frequency::monthly()->value, Frequency::structured()->value], true)) {
            $paymentTermInMonths = $this->application->loan?->actual_term_months;

            return sprintf('%s (%s Months)', $value, $paymentTermInMonths);
        }

        return $value;
    }

    protected function productType(): string
    {
        return $this->application->loan?->product_type?->toLabel() ?? '-';
    }

    protected function lender(): string
    {
        return filled($this->application->loan?->lender_name) ? $this->application->loan->lender_name : '-';
    }

    protected function loanReference(): string
    {
        return $this->application->loan?->actual_lender_reference ?: '-';
    }

    protected function amountFinancedExBrokerage(): string
    {
        return $this->amortisation()?->amountFinancedExBrokerage->toDollars() ?: '-';
    }

    protected function amountFinancedIncBrokerage(): string
    {
        return $this->amortisation()?->amountFinancedIncBrokerage->toDollars() ?: '-';
    }

    protected function financeForBusinessPurposes(): string
    {
        return $this->application->loan?->finance_for_business_purposes ?: '-';
    }

    protected function wholesaleRate(): string
    {
        return sprintf(
            '%s %%',
            BigDecimal::of($this->application->loan?->actual_base_rate ?: 0)->toScale(2, RoundingMode::HALF_UP),
        );
    }

    protected function effectiveRate(): string
    {
        return sprintf(
            '%s %%',
            BigDecimal::of($this->amortisation()?->effectiveRate ?: 0)->toScale(2, RoundingMode::HALF_UP),
        );
    }

    protected function netBalloon(): string
    {
        return $this->application->loan?->balloon->formatted() ?: '-';
    }

    protected function brokerageExGst(): string
    {
        return $this->application->loan?->brokerage_ex_gst->formatted() ?: '-';
    }

    protected function brokerageIncGst(): string
    {
        return $this->application->loan?->brokerage_inc_gst->formatted(false) ?: '-';
    }

    protected function itcApplies(): string
    {
        return YesNo::fromBooleanValue($this->application->loan?->itc_applies ?: false)?->value ?: YesNo::No->value;
    }

    protected function estimatedSettlement(): string
    {
        return $this->application->settlement_date?->format('d/m/Y') ?: '-';
    }

    protected function estimatedMaturity(): string
    {
        return $this->application->loan?->maturity_date?->format('d/m/Y') ?: '-';
    }

    protected function totalAmountFinanced(): string
    {
        return $this->application->loan?->actual_total_amount_financed
            ? Money::make($this->application->loan->actual_total_amount_financed)->toDollars()
            : '-';
    }

    protected function gstFreeAmount(): string
    {
        return $this->application->loan?->gst_free_amount?->toDollars() ?: '-';
    }

    protected function isCarLoan(): string
    {
        return YesNo::fromBooleanValue($this->application->loan?->is_car_loan ?: false)?->value ?: '-';
    }

    protected function lctApplies(): string
    {
        return YesNo::fromBooleanValue($this->application->loan?->lct_applies ?: false)?->value ?: '-';
    }

    protected function fuelEfficient(): string
    {
        return YesNo::fromBooleanValue($this->application->loan?->is_fuel_efficient ?: false)?->value ?: '-';
    }

    protected function paymentFrequency(): string
    {
        return $this->application->loan?->actual_payment_frequency ?: '-';
    }

    protected function paymentTerms(): string
    {
        return $this->application->loan?->actual_payment_terms ?: '-';
    }

    protected function regularRepaymentExAkf(): string
    {
        return $this->amortisation()?->regularPayment->toDollars() ?: '-';
    }

    protected function monthlyAccountKeepingFee(): string
    {
        return Money::make($this->application->loan?->actual_account_fee)->toDollars();
    }

    protected function regularMonthlyPaymentIncAkf(): string
    {
        return Money::make($this->application->loan?->actual_monthly_payments)->toDollars();
    }

    protected function totalRepayments(): string
    {
        return $this->amortisation()?->totalRepayments->toDollars() ?: '-';
    }

    protected function totalInterestPayable(): string
    {
        return $this->amortisation()?->totalInterestPayable->toDollars() ?: '-';
    }

    protected function isGstExempt(): string
    {
        return YesNo::fromBooleanValue($this->application->loan?->is_gst_exempt ?: false)?->value ?: '-';
    }

    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\Models\Application\ScheduledPayment>  $scheduledPayments
     */
    protected function formatStructuredPayments(Collection $scheduledPayments): Collection
    {
        return $scheduledPayments
            ->map(fn (ScheduledPayment $payment) => new readonly class($payment)
            {
                public int $repayment;

                public string $date;

                public string $paymentAmount;

                public string $plusRegularRepayment;

                public function __construct(
                    public ScheduledPayment $payment,
                ) {
                    $this->repayment = $this->payment->period;
                    $this->date = $this->payment->date->format('d/m/Y');
                    $this->paymentAmount = $this->payment->payment_amount?->toDollars() ?: '-';
                    $this->plusRegularRepayment = YesNo::fromBooleanValue($this->payment->plus_regular_payment ?: false)?->value ?: '-';
                }
            })
            ->values();
    }
}
