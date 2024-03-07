<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

class UpdateLiabilityData extends Data
{
    public function __construct(
        public Optional|string|null $financial_institution,
        public Optional|string|null $other_institution,
        public Optional|float|null $amount_owing,
        public Optional|float|null $amount_financed,
    ) {
    }

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return new static(
            financial_institution: $request->optional('liabilityDetails.financialInstitution'),
            other_institution: $request->optional('liabilityDetails.otherInstitution'),
            amount_owing: $request->optional(
                'liabilityDetails.amountOwing',
                fn ($value) => Money::make($value)->toFloat()
            ),
            amount_financed: $request->optional(
                'liabilityDetails.amountFinanced',
                fn ($value) => Money::make($value)->toFloat()
            )
        );
    }
}
