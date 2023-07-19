<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self individual()
 * @method static self nonBorrowerSpouse()
 * @method static bool isIndividual(int|string $value = null)
 * @method static bool isNonborrowerSpouse(int|string $value = null)
 */
class IndividualApplicantType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }

    protected static function values(): array
    {
        return [
            'individual' => 'INDIVIDUAL',
            'nonBorrowerSpouse' => 'NON_BORROWER_SPOUSE',
        ];
    }
}
