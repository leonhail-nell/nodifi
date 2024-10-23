<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Enums\LoanTerm;
use App\Models\Application\BidLender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ClientPreferencesData extends Data
{
    public function __construct(
        public Money $loanAmount,
        public ?LoanTerm $term,
        public Money $payment,
        public ?Frequency $paymentFrequency,
        public ?string $preferredLender,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            loanAmount: Money::make($loan->actual_required_loan_amount),
            term: LoanTerm::tryFromNull($loan->actual_term_months),
            payment: Money::make($loan->actual_total_amount_financed),
            paymentFrequency: Frequency::tryFromNull($loan->actual_payment_frequency),
            preferredLender: $loan->actualLender?->name,
        );
    }

    public static function fromBidLender(BidLender $lender): self
    {
        return new self(
            loanAmount: Money::make($lender->required_loan_amount),
            term: LoanTerm::tryFromNull($lender->loan_term),
            payment: Money::make($lender->monthly_payment),
            paymentFrequency: null,
            preferredLender: '',
        );
    }
}
