<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Calculators\StructuredPayments\Actions\CalculateStructuredPayments;
use App\Calculators\StructuredPayments\Data\AmortisationFormData;
use App\Calculators\StructuredPayments\Data\Output;
use App\Data\Data;
use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Log;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Throwable;

#[TypeScript]
final class CalculatedLoanDetailsData extends Data
{
    public function __construct(
        public readonly ProductType $productType,
        public readonly Money $amountRequired,
        public readonly Money $amountFinanced,
        public readonly Money $totalFinancedFees,
        public readonly Money $totalUpfrontFees,
        public readonly FixedPayment $balloon,
        public readonly BrokerageMethod $brokerageMethod,
        public readonly FixedPayment $brokerageIncGst,
        public readonly FixedPayment $brokerageExGst,
        public readonly Money $regularRepayment,
        public readonly Money $monthlyRepayment,
        public readonly bool $isRegularRepaymentAdjusted,
        public readonly bool $isEffectiveRateAdjusted,
        public readonly bool $isAmortisationSuccessful,
        public readonly ?CarbonInterface $maturityDate,
        public readonly ?Output $amortisationOutput,
        public readonly int $paymentTermInMonths,
    ) {}

    public static function fromRequest(
        UpdateLoanDetailsRequest $request,
        Application $application,
        CalculateStructuredPayments $calculate,
    ): self {
        $details = LoanDetails::fromUpdateLoanDetailsRequest($request, $application);

        $amortisation = ! $details->productType->supportsStructuredPayments() ? null : rescue(
            callback: fn () => $calculate->__invoke(AmortisationFormData::fromLoanDetails($details)->toInput()),
            report: fn (Throwable $ex) => Log::warning('Failed to amortise loan when running calculations on loan details.', [
                'exception' => $ex,
            ]),
        );

        return new self(
            productType: $details->productType,
            amountRequired: $details->amountRequired(),
            amountFinanced: $details->amountFinanced(),
            totalFinancedFees: $details->totalFinancedFees(),
            totalUpfrontFees: $details->totalUpfrontFees(),
            regularRepayment: $amortisation?->regularPayment ?: $details->regularRepayment,
            monthlyRepayment: $details
                ->withRegularRepayment($amortisation?->regularPayment ?: $details->regularRepayment)
                ->monthlyRepayment(),
            isRegularRepaymentAdjusted: $details->isRegularRepaymentAdjusted,
            isEffectiveRateAdjusted: $details->isEffectiveRateAdjusted,
            maturityDate: $details->maturityDate(),
            balloon: FixedPayment::fromFixedPayment($details->balloon()),
            brokerageMethod: BrokerageMethod::from($request->input('brokerage.method')),
            brokerageIncGst: FixedPayment::fromFixedPayment($details->brokerageIncGst()),
            brokerageExGst: FixedPayment::fromFixedPayment($details->brokerageExGst()),
            amortisationOutput: $amortisation,
            isAmortisationSuccessful: (! $details->productType->supportsStructuredPayments()) || filled($amortisation),
            paymentTermInMonths: $details->paymentTermInMonths(),
        );
    }
}
