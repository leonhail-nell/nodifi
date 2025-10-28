<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PaymentTerm;
use Spatie\Enum\Enum;

/**
 * @method static self advance()
 * @method static self arrears()
 * @method static bool isAdvance(int|string $value = null)
 * @method static bool isArrears(int|string $value = null)
 */
class PaymentMode extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PaymentTerm::inAdvance()->value => self::advance()->value,
            PaymentTerm::inArrears()->value => self::arrears()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'advance' => 'Advance',
            'arrears' => 'Arrears',
        ];
    }

    public function nodifiEnum(): string
    {
        return PaymentTerm::class;
    }
}
