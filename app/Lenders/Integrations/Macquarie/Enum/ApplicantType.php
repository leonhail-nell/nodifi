<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Part as NodifiPart;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self individual()
 * @method static self nonBorrowerSpouse()
 * @method static bool isIndividual(int|string $value = null)
 * @method static bool isNonBorrowerSpouse(int|string $value = null)
 */
class ApplicantType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiPart::applicant()->value => static::individual()->value,
            NodifiPart::nonBorrowingSpouse()->value => static::nonBorrowerSpouse()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'individual' => 'INDIVIDUAL',
            'nonBorrowerSpouse' => 'NON_BORROWER_SPOUSE',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiPart::class;
    }
}
