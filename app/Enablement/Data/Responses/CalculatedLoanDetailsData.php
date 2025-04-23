<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enablement\Enums\BrokerageMethod;
use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enablement\Support\LoanDetails;
use App\Enums\Applications\ProductType;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class CalculatedLoanDetailsData extends Data
{
    public function __construct(
        public readonly ProductType $productType,
        public readonly Money $amountRequired,
        public readonly Money $amountFinanced,
        public readonly Money $totalFinancedFees,
        public readonly Money $totalUpfrontFees,
        public readonly ?CarbonInterface $maturityDate,
        public readonly FixedPayment $balloon,
        public readonly BrokerageMethod $brokerageMethod,
        public readonly FixedPayment $brokerageIncGst,
        public readonly FixedPayment $brokerageExGst,
    ) {}

    public static function fromRequest(UpdateLoanDetailsRequest $request, Application $application): self
    {
        $details = LoanDetails::fromUpdateLoanDetailsRequest($request, $application);

        return new self(
            productType: $details->productType,
            amountRequired: $details->amountRequired(),
            amountFinanced: $details->amountFinanced(),
            totalFinancedFees: $details->totalFinancedFees(),
            totalUpfrontFees: $details->totalUpfrontFees(),
            maturityDate: $details->maturityDate(),
            balloon: FixedPayment::fromFixedPayment($details->balloon()),
            brokerageMethod: BrokerageMethod::from($request->input('brokerage.method')),
            brokerageIncGst: FixedPayment::fromFixedPayment($details->brokerageIncGst()),
            brokerageExGst: FixedPayment::fromFixedPayment($details->brokerageExGst()),
        );
    }
}
