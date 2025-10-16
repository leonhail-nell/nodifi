<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses;

use App\Data\Data;
use App\Enums\LoanTerm;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\PaymentTerm;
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
        $loanTerm = LoanTerm::tryFrom($application->loan?->actual_term_months ?: 0) ?: LoanTerm::TERM_60_MONTHS;
        $paymentTerm = PaymentTerm::tryFrom($application->loan?->actual_payment_terms) ?: PaymentTerm::inArrears();
        $term = sprintf('%s Months %s', $loanTerm->value, $paymentTerm->value);

        return new self(
            loanWriterEmail: $application->loan_writer->email ?? '',
            applicationNumber: $application->loan?->actual_lender_reference,
            brokerageIncGst: Money::makeWhen($application->loan?->actual_broker_commission_inc_gst),
            term: $term,
            requiredAmount: Money::makeWhen($application->loan?->actual_required_loan_amount),
            customerRate: $application->loan?->actual_customer_rate,
            baseRate: $application->loan?->actual_base_rate,
            balloon: $application->loan?->balloon
              ? FixedPayment::fromFixedPayment($application->loan->balloon)
              : null,
            originationFee: Money::makeWhen($application->loan?->actual_broker_fee),
            establishmentFee: Money::makeWhen($application->loan?->actual_bank_fees),
        );
    }
}
