<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self boarding()
 * @method static self caravan()
 * @method static self other()
 * @method static self ownHome()
 * @method static self ownHomeMortgage()
 * @method static self renting()
 * @method static self suppliedByEmployer()
 * @method static self withParents()
 *
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnHome(int|string $value = null)
 * @method static bool isOwnHomeMortgage(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 * @method static bool isSuppliedByEmployer(int|string $value = null)
 * @method static bool isWithParents(int|string $value = null)
 */
class HousingStatus extends Enum
{
    public function toNodifi(): ?string
    {
        return Arr::get([
            'boarding' => 'Boarder',
            'caravan' => 'Boarder',
            'other' => 'Renter - Private',
            'ownHome' => 'Own Outright',
            'ownHomeMortgage' => 'Mortgage - Owner Occupied',
            'renting' => 'Renter - Agent',
            'suppliedByEmployer' => 'Employer Provided',
            'withParents' => 'Living With Parents',
        ], $this->label) ?: $this->value;
    }

    protected static function values(): array
    {
        return [
            'boarding' => 'Boarding',
            'caravan' => 'Caravan',
            'other' => 'Other',
            'ownHome' => 'Own Home',
            'ownHomeMortgage' => 'Own Home Mortgage',
            'renting' => 'Renting',
            'suppliedByEmployer' => 'Supplied by Employer',
            'withParents' => 'With Parents',
        ];
    }
}
