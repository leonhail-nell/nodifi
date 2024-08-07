<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self business()
 * @method static self investment()
 * @method static self ownerOccupied()
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isInvestment(int|string $value = null)
 * @method static bool isOwnerOccupied(int|string $value = null)
 */
class PrimaryPurposeRealEstateAsset extends Enum
{
    protected static function values(): array
    {
        return [
            'business' => 'Business',
            'investment' => 'Investment',
            'ownerOccupied' => 'Owner Occupied',
        ];
    }

    public function assetKind(): ?string
    {
        return [
            'business' => '10-14',
            'investment' => '10-14',
            'ownerOccupied' => '10-16',
        ][$this->label] ?? null;
    }

    public function expenseKind(): ?string
    {
        return [
            'investment' => '11-30',
            'ownerOccupied' => '11-6',
        ][$this->label] ?? null;
    }

    public function liabilityKind(): ?string
    {
        return [
            'investment' => '13-20',
            'ownerOccupied' => '13-21',
        ][$this->label] ?? null;
    }
}
