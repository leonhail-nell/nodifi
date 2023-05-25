<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;

final class AssetType extends DataTransferObject
{
    public string $UniqueID;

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

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'AssetType' => $this->assetType?->value,
            'RentalIncomeMonthly' => $this->rentalIncomeMonthly?->toDecimal(),
            'Value' => $this->value?->toDecimal(),
        ]);
    }
}
