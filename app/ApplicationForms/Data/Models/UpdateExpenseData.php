<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

class UpdateExpenseData extends Data
{
    public function __construct(
        public Optional|float|null $payment_amount,
        public Optional|string|null $payment_frequency,
    ) {
    }

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return new static(
            payment_amount: $request->optional(
                'expenseDetails.paymentAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            payment_frequency: $request->optional('expenseDetails.paymentFrequency')
        );
    }
}
