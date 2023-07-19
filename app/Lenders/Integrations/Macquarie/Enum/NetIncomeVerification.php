<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Kinds\Income as IncomeKind;
use Spatie\Enum\Enum;

/**
 * @method static self payg()
 * @method static self others()
 * @method static bool isPayg(int|string $value = null)
 * @method static bool isOthers(int|string $value = null)
 */
class NetIncomeVerification extends Enum
{
    public static function incomeVerification(string $kind): self
    {
        return IncomeKind::tryFrom($kind)?->equals(IncomeKind::PAYGEmployment()) ? self::payg() : self::others();
    }

    protected static function values(): array
    {
        return [
            'payg' => 'PAYG',
            'others' => 'OTHERS',
        ];
    }
}
