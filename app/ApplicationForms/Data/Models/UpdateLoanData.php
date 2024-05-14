<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

class UpdateLoanData extends Data
{
    public function __construct(
        public Optional|float|null $requested_required_loan_amount,
        public Optional|float|null $requested_balloon,
        public Optional|string|null $personal_loan_reason,
        public Optional|int|null $requested_term_months,
        public Optional|float|null $budgeted_payment_amount,
        public Optional|string|null $requested_payment_frequency,
    ) {
    }

    public static function fromUpdatePreferencesAndPrioritiesRequest(
        UpdatePreferencesAndPrioritiesRequest $request,
    ): self {
        return new static(
            requested_required_loan_amount: $request->optional(
                'preferences.preferredLoanAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            requested_balloon: $request->optional(
                'preferences.preferredBalloon',
                fn ($value) => Money::make($value)->toFloat()
            ),
            personal_loan_reason: $request->optional('preferences.personalLoanReason'),
            requested_term_months: $request->optional('preferences.preferredTerm', fn ($value) => intval($value)),
            budgeted_payment_amount: $request->optional(
                'preferences.preferredPayment',
                fn ($value) => Money::make($value)->toFloat()
            ),
            requested_payment_frequency: $request->optional('preferences.preferredFrequency'),
        );
    }
}
