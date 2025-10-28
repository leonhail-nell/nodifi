<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self individual()
 * @method static self nonBorrowerSpouse()
 * @method static bool isIndividual(int|string $value = null)
 * @method static bool isNonborrowerSpouse(int|string $value = null)
 */
class IndividualApplicantType extends BaseEnum
{
    protected static function values(): array
    {
        return [
            'individual' => 'INDIVIDUAL',
            'nonBorrowerSpouse' => 'NON_BORROWER_SPOUSE',
        ];
    }
}
