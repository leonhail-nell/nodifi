<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self business()
 * @method static self investment()
 * @method static self ownerOccupied()
 *
 * @method static bool isBusiness(int|string $value = null)
 * @method static bool isInvestment(int|string $value = null)
 * @method static bool isOwnerOccupied(int|string $value = null)
 */
class PrimaryPurposeRealEstateAsset extends Enum
{
    public function asset(): ?string
    {
        return Arr::get([
            'investment' => '10-16',
            'ownerOccupied' => '10-14',
        ], $this->label);
    }

    public function expense(): ?string
    {
        return Arr::get([
            'investment' => '11-30',
            'ownerOccupied' => '11-6',
        ], $this->label);
    }

    public function liability(): ?string
    {
        return Arr::get([
            'investment' => '13-20',
            'ownerOccupied' => '13-21',
        ], $this->label);
    }

    protected static function values(): array
    {
        return [
            'business' => 'Business',
            'investment' => 'Investment',
            'ownerOccupied' => 'Owner Occupied',
        ];
    }
}
