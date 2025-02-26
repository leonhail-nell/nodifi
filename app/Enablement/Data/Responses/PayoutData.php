<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Enablement\Http\Requests\UpdateLoanDetailsRequest;
use App\Enablement\Http\Requests\UpdatePayoutDetailsRequest;
use App\Models\Application\Loan;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PayoutData extends Data
{
    public function __construct(
        public ?Money $payoutQuote,
        public ?Money $actualPayoutAmount,
        public ?CarbonInterface $payoutExpiry,
        public ?CarbonInterface $actualPayoutDate,
    ) {}

    public static function fromLoan(Loan $loan): self
    {
        return new self(
            actualPayoutAmount: Money::makeWhen($loan->actual_payout_amount),
            payoutQuote: Money::makeWhen($loan->payout_quote),
            payoutExpiry: $loan->payout_expiry,
            actualPayoutDate: $loan->application?->actual_early_payout_date,
        );
    }

    public static function fromUpdateLoanDetailsRequest(UpdateLoanDetailsRequest $request): self
    {
        return new self(
            actualPayoutAmount: Money::makeWhen($request->input('payout.actualPayoutAmount')),
            payoutQuote: Money::makeWhen($request->input('payout.payoutQuote')),
            payoutExpiry: $request->date('payout.payoutQuoteExpiry'),
            actualPayoutDate: $request->date('payout.actualPayoutDate'),
        );
    }

    public static function fromUpdatePayoutDetailsRequest(UpdatePayoutDetailsRequest $request): self
    {
        return new self(
            actualPayoutAmount: Money::makeWhen($request->input('actualPayoutAmount')),
            payoutQuote: Money::makeWhen($request->input('quotedPayoutAmount')),
            payoutExpiry: $request->date('quotedPayoutExpiryDate'),
            actualPayoutDate: $request->date('actualPayoutDate'),
        );
    }
}
