<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Data\Responses;

use App\Data\Data;
use App\Enums\LoanTerm;
use App\Enums\Settlement;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PreferencesData extends Data
{
    public function __construct(
        public ?Money $preferredLoanAmount,
        public ?Money $preferredBalloon,
        public ?PersonalLoanReason $personalLoanReason,
        public ?LoanTerm $preferredTerm,
        public ?Settlement $preferredSettlement,
        public ?Money $preferredPayment,
        public ?Frequency $preferredFrequency,
        public ?bool $additionalPayments,
        public string $preferredLender,
        public string $lenderReason,
    ) {}

    public static function fromApplicationForBid(Application $application): self
    {
        $loan = $application->loan;
        $bid = $application->bid;

        return new self(
            preferredLoanAmount: filled($loan?->requested_required_loan_amount)
                ? Money::make($loan?->requested_required_loan_amount)
                : null,
            preferredBalloon: filled($loan?->requested_balloon)
                ? Money::make($loan?->requested_balloon)
                : null,
            personalLoanReason: PersonalLoanReason::tryFromNull($loan?->personal_loan_reason),
            preferredTerm: LoanTerm::tryFromNull($loan?->requested_term_months),
            preferredSettlement: Settlement::tryFromNull($bid?->client_settlement),
            preferredPayment: filled($loan?->budgeted_payment_amount)
                ? Money::make($loan?->budgeted_payment_amount)
                : null,
            preferredFrequency: Frequency::tryFromNull($loan?->requested_payment_frequency),
            additionalPayments: YesNo::tryFromNull($bid?->client_additional_payments)?->toBoolean(),
            preferredLender: $bid?->client_lender_preference ?: '',
            lenderReason: $bid?->why_this_lender ?: '',
        );
    }

    public static function fromApplicationForCpd(Application $application): self
    {
        $loan = $application->loan;
        $cpd = $application->creditProposalDisclosure;

        return new self(
            preferredLoanAmount: filled($loan?->requested_required_loan_amount)
                ? Money::make($loan->requested_required_loan_amount)
                : null,
            preferredBalloon: filled($loan?->requested_balloon)
                ? Money::make($loan->requested_balloon)
                : null,
            personalLoanReason: PersonalLoanReason::tryFromNull($loan?->personal_loan_reason),
            preferredTerm: LoanTerm::tryFromNull($loan?->requested_term_months),
            preferredSettlement: Settlement::tryFromNull($cpd?->client_settlement),
            preferredPayment: filled($loan?->budgeted_payment_amount)
                ? Money::make($loan->budgeted_payment_amount)
                : null,
            preferredFrequency: Frequency::tryFromNull($loan?->requested_payment_frequency),
            additionalPayments: YesNo::tryFromNull($cpd?->client_additional_payments)?->toBoolean(),
            preferredLender: $cpd?->client_lender_preference ?: '',
            lenderReason: $cpd?->why_this_lender ?: '',
        );
    }
}
