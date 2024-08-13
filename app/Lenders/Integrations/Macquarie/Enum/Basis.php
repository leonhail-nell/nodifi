<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PaymentTerm;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self advanced()
 * @method static self arrears()
 * @method static bool isAdvanced(int|string $value = null)
 * @method static bool isArrears(int|string $value = null)
 */
class Basis extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PaymentTerm::inAdvance()->value => static::advanced()->value,
            PaymentTerm::inArrears()->value => static::arrears()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'advanced' => 'ADVANCED',
            'arrears' => 'ARREARS',
        ];
    }

    public function nodifiEnum(): string
    {
        return PaymentTerm::class;
    }
}
