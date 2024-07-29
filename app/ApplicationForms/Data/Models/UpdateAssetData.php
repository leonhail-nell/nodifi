<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveAssetRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveInvestmentPropertyRequest;
use App\ApplicationForms\AssetsAndLiabilities\Http\Requests\SaveOwnerOccupiedPropertyRequest;
use App\ApplicationForms\People\Requests\UpdateAddressRequest;
use App\Data\Data;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Optional;

final class UpdateAssetData extends Data
{
    public function __construct(
        public Optional|string $kind_id,
        public Optional|float|null $asset_value,
        public Optional|string|null $financial_institution,
        public Optional|string|null $other_institution,
        public Optional|string|null $asset_description,
        public Optional|string|null $year_of_manufacture,
        public Optional|string|null $make,
        public Optional|string|null $model,
    ) {}

    public static function fromUpdateAddressRequest(UpdateAddressRequest $request): self
    {
        return self::defaultOptional([
            'kind_id' => (string) Kinds\Asset::ownerOccupied(),
            'asset_value' => $request->optional(
                'assetDetails.assetValue',
                fn ($value) => Money::make($value)->toFloat()
            ),
        ]);
    }

    public static function fromSaveAssetRequest(SaveAssetRequest $request): self
    {
        return self::defaultOptional([
            'kind_id' => $request->optional('kind'),
            'asset_value' => $request->optional(
                'value',
                fn ($value) => Money::make($value)->toFloat(),
            ),
            'financial_institution' => $request->optional('financialInstitution'),
            'other_institution' => $request->optional('otherInstitution'),
            'asset_description' => $request->optional('description'),
            'year_of_manufacture' => $request->optional('year'),
            'make' => $request->optional('make'),
            'model' => $request->optional('model'),
        ]);
    }

    public static function fromSavePropertyRequest(
        SaveOwnerOccupiedPropertyRequest
        |SaveInvestmentPropertyRequest $request,
    ): self {
        return self::defaultOptional([
            'asset_value' => $request->optional(
                'value',
                fn ($value) => Money::make($value)->toFloat(),
            ),
        ]);
    }

    public function withKind(Kinds\Asset $kind): self
    {
        return self::defaultOptional([
            'kind_id' => (string) $kind,
            ...$this->toArray(),
        ]);
    }
}
