<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Asset;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;

final class AssetType extends DataTransferObject
{
    public ?Enum\Asset\AssetType $assetType;

    public ?string $description;

    public ?OwnershipType $ownership;

    public ?Money $rentalIncomeMonthly;

    public ?Money $value;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'rentalIncomeMonthly' => $this->makeMoney($parameters['rentalIncomeMonthly'] ?? null),
            'value' => $this->makeMoney($parameters['value'] ?? null),
        ]));
    }

    public static function fromAsset(Asset $asset): static
    {
        return new self([
            'UniqueID' => ModelStore::remember($asset),
            'assetType' => Enum\Asset\AssetType::fromNodifi($asset->kind_id),
            'description' => $asset->asset_description,
            'ownership' => OwnershipType::fromAsset($asset),
            'value' => $asset->asset_value,
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray()));
    }
}
