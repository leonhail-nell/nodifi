<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveAssetRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveLiabilityRequest;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Enums\YesNo;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

final class UpdateLiabilityData extends Data
{
    public function __construct(
        public Optional|string $kind_id,
        public Optional|string|null $description_other,
        public Optional|string|null $financial_institution,
        public Optional|string|null $other_institution,
        public Optional|float|null $amount_owing,
        public Optional|float|null $amount_financed,
        public Optional|float|null $credit_limit,
        public Optional|string|null $to_be_paid_out,
    ) {
    }

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return self::defaultOptional([
            'financial_institution' => $request->optional('liabilityDetails.financialInstitution'),
            'other_institution' => $request->optional('liabilityDetails.otherInstitution'),
            'amount_owing' => $request->optional(
                'liabilityDetails.amountOwing',
                fn ($value) => Money::make($value)->toFloat()
            ),
            'amount_financed' => $request->optional(
                'liabilityDetails.amountFinanced',
                fn ($value) => Money::make($value)->toFloat()
            ),
        ]);
    }

    public static function fromSaveLiabilityRequest(SaveLiabilityRequest $request): self
    {
        return new self(
            kind_id: $request->input('kind'),
            description_other: $request->optional('description'),
            amount_owing: $request->optional(
                'amountOwing',
                fn ($value) => Money::make($value)->toFloat()
            ),
            amount_financed: $request->optional(
                'amountFinanced',
                fn ($value) => Money::make($value)->toFloat()
            ),
            credit_limit: $request->optional(
                'creditLimit',
                fn ($value) => Money::make($value)->toFloat()
            ),
            financial_institution: $request->optional('financialInstitution'),
            other_institution: $request->optional('otherInstitution'),
            to_be_paid_out: $request->optional(
                'toBePaidOut',
                fn ($value) => YesNo::fromBooleanValue(filter_var($value, FILTER_VALIDATE_BOOLEAN))->value
            ),
        );
    }

    public static function fromSaveAssetRequest(SaveAssetRequest $request): self
    {
        return new self(
            kind_id: $request->input('liability.kind'),
            description_other: $request->optional('liability.description'),
            amount_owing: $request->optional(
                'liability.amountOwing',
                fn ($value) => Money::make($value)->toFloat()
            ),
            amount_financed: $request->optional(
                'liability.amountFinanced',
                fn ($value) => Money::make($value)->toFloat()
            ),
            credit_limit: $request->optional(
                'liability.creditLimit',
                fn ($value) => Money::make($value)->toFloat()
            ),
            financial_institution: $request->optional('liability.financialInstitution'),
            other_institution: $request->optional('liability.otherInstitution'),
            to_be_paid_out: $request->optional(
                'liability.toBePaidOut',
                fn ($value) => YesNo::fromBooleanValue(filter_var($value, FILTER_VALIDATE_BOOLEAN))->value
            ),
        );
    }
}
