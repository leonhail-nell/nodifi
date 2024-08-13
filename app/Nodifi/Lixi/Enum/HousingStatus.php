<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use App\Nodifi\Lixi\Enum\Concerns\IdentifiesExpenseTypes;
use App\Nodifi\Lixi\Enum\Contracts\ExpenseIdentifier;

/**
 * @method static self boarding()
 * @method static self caravan()
 * @method static self other()
 * @method static self ownHome()
 * @method static self ownHomeMortgage()
 * @method static self renting()
 * @method static self suppliedByEmployer()
 * @method static self withParents()
 * @method static bool isBoarding(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOwnHome(int|string $value = null)
 * @method static bool isOwnHomeMortgage(int|string $value = null)
 * @method static bool isRenting(int|string $value = null)
 * @method static bool isSuppliedByEmployer(int|string $value = null)
 * @method static bool isWithParents(int|string $value = null)
 */
class HousingStatus extends Enum implements ExpenseIdentifier
{
    use IdentifiesExpenseTypes;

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

    public function toNodifi(): ?string
    {
        return [
            'boarding' => 'Boarder',
            'caravan' => 'Boarder',
            'other' => 'Renter - Private',
            'ownHome' => 'Own Outright',
            'ownHomeMortgage' => 'Mortgage - Owner Occupied',
            'renting' => 'Renter - Agent',
            'suppliedByEmployer' => 'Employer Provided',
            'withParents' => 'Living With Parents',
        ][$this->label] ?? $this->value;
    }

    public function expenseKind(): ?string
    {
        return [
            'boarding' => '11-3',
            'caravan' => '11-3',
            'other' => '11-9',
            'ownHome' => '11-7',
            'ownHomeMortgage' => '11-6',
            'renting' => '11-8',
            'suppliedByEmployer' => '11-4',
            'withParents' => '11-5',
        ][$this->label] ?? null;
    }
}
