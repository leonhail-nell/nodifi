<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveAssetRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveLiabilityRequest;
use App\ApplicationForms\Expenses\Requests\UpdateAccommodationExpenseRequest;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

final class UpdateExpenseData extends Data
{
    public function __construct(
        public Optional|string $kind_id,
        public Optional|float|null $payment_amount,
        public Optional|string|null $payment_frequency,
    ) {
    }

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return new self(
            kind_id: $request->optional(
                'situation',
                fn ($value) => ResidentialSituation::from($value)->toExpenseKind()->value
            ) ?: Optional::create(),
            payment_amount: $request->optional(
                'expenseDetails.paymentAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            payment_frequency: $request->optional('expenseDetails.paymentFrequency')
        );
    }

    public static function fromUpdateAccommodationExpenseRequest(UpdateAccommodationExpenseRequest $request): self
    {
        return new self(
            kind_id: $request->optional('kind'),
            payment_amount: $request->optional(
                'paymentAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            payment_frequency: $request->optional('paymentFrequency')
        );
    }

    public static function fromSaveLiabilityRequest(SaveLiabilityRequest $request): self
    {
        return self::defaultOptional([
            'payment_amount' => $request->optional(
                'paymentAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'payment_frequency' => $request->optional('paymentFrequency'),
        ]);
    }

    public static function fromSaveAssetRequest(SaveAssetRequest $request): self
    {
        return self::defaultOptional([
            'payment_amount' => $request->optional(
                'liability.paymentAmount',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'payment_frequency' => $request->optional('liability.paymentFrequency'),
        ]);
    }
}
