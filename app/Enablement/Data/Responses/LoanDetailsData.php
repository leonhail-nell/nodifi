<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Input\ScheduledPayment;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Enablement\Data\ScheduledPaymentData;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Enums\RepaymentType;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Log;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Throwable;

#[TypeScript]
final class LoanDetailsData extends Data
{
    public function __construct(
        public string $id,
        public bool $isApplicationClosed,
        public bool $isUnsecured,
        public bool $isGstExempt,
        public Money $gstFreeAmount,
        public bool $isCarLoan,
        public bool $lctApplies,
        public bool $isFuelEfficient,
        public bool $itcApplies,
        public ?ProductType $productType,
        public ?RepaymentType $repaymentType,
        public ?CarbonInterface $settlementDate,
        public ?CarbonInterface $estimatedSettlement,
        public ?CarbonInterface $maturityDate,
        public LenderDetailsData $lenderDetailsData,
        public FundingInsuranceData $fundingInsuranceData,
        public ?FundingRequirementsData $fundingRequirementsData,
        /** @var ScheduledPayment[] */
        public array $scheduledPayments,

        public readonly bool $isAmortisationSuccessful,
        public readonly ?Output $amortisationOutput,
    ) {}

    public static function fromLoan(
        Loan $loan,
        CalculateStructuredPayments $calculate,
    ): self {
        $application = $loan->application()->firstOrFail();
        $isUnsecured = $loan->isUnsecured();
        $details = LoanDetails::fromApplication($application);

        $amortisation = ! $details->productType->supportsStructuredPayments() ? null : rescue(
            callback: fn () => $calculate->__invoke(
                input: AmortisationFormData::fromLoanDetails($details)->toInput(),
                schedule: $loan->amortisationSchedule,
            ),
            report: fn (Throwable $ex) => Log::warning('Failed to amortise loan when running calculations on loan details.', [
                'exception' => $ex,
            ]),
        );

        return new self(
            id: $loan->id,
            isApplicationClosed: $loan->application?->isClosed() ?: false,
            isUnsecured: $isUnsecured,
            productType: $loan->product_type ?: ProductType::defaultForApplication($application),
            repaymentType: $loan->repayment_type,
            settlementDate: $loan->application?->status?->isClosedWon() ? $application->settlement_date : null,
            estimatedSettlement: $loan->estimated_settlement,
            maturityDate: $loan->maturity_date,
            isGstExempt: $loan->is_gst_exempt,
            gstFreeAmount: Money::make($loan->gst_free_amount),
            isCarLoan: $loan->is_car_loan,
            lctApplies: $loan->lct_applies,
            isFuelEfficient: $loan->is_fuel_efficient,
            itcApplies: $loan->itc_applies,
            lenderDetailsData: LenderDetailsData::fromLoan($loan),
            fundingInsuranceData: FundingInsuranceData::fromLoan($loan),
            fundingRequirementsData: $isUnsecured
                ? null
                : FundingRequirementsData::fromLoan($loan),
            scheduledPayments: $loan
                ->scheduledPayments
                ->map(ScheduledPaymentData::fromScheduledPayment(...))
                ->map->toCalculatorInput()
                ->all(),

            isAmortisationSuccessful: (! $details->productType->supportsStructuredPayments()) || filled($amortisation),
            amortisationOutput: $amortisation,
        );
    }
}
