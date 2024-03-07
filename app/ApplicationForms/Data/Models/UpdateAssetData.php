<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

class UpdateAssetData extends Data
{
    public function __construct(
        public Optional|float|null $asset_value,
    ) {
    }

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return new static(
            asset_value: $request->optional(
                'assetDetails.assetValue',
                fn ($value) => Money::make($value)->toFloat()
            )
        );
    }
}
