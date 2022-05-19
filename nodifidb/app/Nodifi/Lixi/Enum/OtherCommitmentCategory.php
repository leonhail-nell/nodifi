<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self board()
 * @method static self childMaintenance()
 * @method static self childAndSpousalMaintenance()
 * @method static self other()
 * @method static self rent()
 *
 * @method static bool isBoard(int|string $value = null)
 * @method static bool isChildMaintenance(int|string $value = null)
 * @method static bool isChildAndSpousalMaintenance(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRent(int|string $value = null)
 */
class OtherCommitmentCategory extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'childMaintenance' => 'living-family-maintenance',
        ], $this->label) ?: $this->value;
    }

    public function expense(): ?string
    {
        return Arr::get([
            'childMaintenance' => '11-16',
        ], $this->label);
    }

    protected static function values(): array
    {
        return [
            'board' => 'Board',
            'childMaintenance' => 'Child Maintenance',
            'childAndSpousalMaintenance' => 'Child and Spousal Maintenance',
            'other' => 'Other',
            'rent' => 'Rent',
        ];
    }
}
