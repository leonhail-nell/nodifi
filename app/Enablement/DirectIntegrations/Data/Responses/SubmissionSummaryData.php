<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enablement\Support\LoanDetails;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SubmissionSummaryData extends Data
{
    public function __construct(
        public string $loanWriterEmail,
        public ?string $applicationNumber,
        public ?Money $requiredAmount,
        public ?float $customerRate,
        public ?float $baseRate,
        public string $term,
        public ?FixedPayment $balloon,
        public ?Money $originationFee,
        public ?Money $establishmentFee,
        public ?Money $brokerageIncGst,
    ) {}

    public static function fromApplication(
        Application $application,
    ): self {
        $details = LoanDetails::fromApplication($application);

        $term = vsprintf('%s %s %s', [
            $details->paymentTerm,
            $details->paymentFrequency->suffix(),
            $details->paymentTerms,
        ]);

        return new self(
            loanWriterEmail: $application->loan_writer?->email ?: '',
            applicationNumber: $application
                ->lenderSubmissions
                ->filter->isSuccessful()
                ->filter->isActive()
                ->sortByDesc->created_at
                ->first()
                ?->external_reference,
            brokerageIncGst: $details->brokerageIncGst()->amount,
            term: $term,
            requiredAmount: $details->amountRequired(),
            customerRate: $details->loanRate,
            baseRate: $details->baseRate,
            balloon: FixedPayment::fromFixedPayment($details->balloon()),
            originationFee: $details->originationFee,
            establishmentFee: $details->establishmentFee,
        );
    }
}
