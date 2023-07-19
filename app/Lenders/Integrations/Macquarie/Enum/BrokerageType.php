<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self amount()
 * @method static self rate()
 * @method static bool isAmount(int|string $value = null)
 * @method static bool isRate(int|string $value = null)
 */
class BrokerageType extends BaseEnum implements Nodifiable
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
            'amount' => 'AMOUNT',
            'rate' => 'RATE',
        ];
    }
}
