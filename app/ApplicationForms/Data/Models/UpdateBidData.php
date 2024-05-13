<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\PreferencesAndPriorities\Requests\UpdatePreferencesAndPrioritiesRequest;
use App\Data\Data;
use App\Enums\ConsumerAsset\CustomerPriority;
use App\Enums\YesNo;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;

class UpdateBidData extends Data
{
    public function __construct(
        public Optional|string|null $client_additional_payments,
        public Optional|string|null $client_settlement,
        public Optional|string $client_lender_preference,
        public Optional|string $why_this_lender,
        public Optional|Collection $customer_priorities,
        public Optional|string $other_priorities,
    ) {
    }

    public static function fromUpdatePreferencesAndPrioritiesRequest(
        UpdatePreferencesAndPrioritiesRequest $request,
    ): self {
        return new static(
            client_additional_payments: $request->optional(
                'preferences.additionalPayments',
                fn ($value) => YesNo::fromBooleanValue($value)->value
            ),
            client_settlement: $request->optional('preferences.preferredSettlement'),
            client_lender_preference: $request->optional('preferences.preferredLender') ?: '',
            why_this_lender: $request->optional('preferences.lenderReason') ?: '',
            customer_priorities: $request->optional(
                'priorities.customerPriorities',
                fn ($values) => collect($values)->map(fn ($value) => CustomerPriority::from($value))
            ) ?: collect(),
            other_priorities: $request->optional('priorities.otherCustomerPriorities') ?: ''
        );
    }
}
