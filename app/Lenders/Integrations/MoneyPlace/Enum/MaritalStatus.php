<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\MaritalStatus  as NodifiMaritalStatus;
use Spatie\Enum\Enum;

/**
 * @method static self single()
 * @method static self married()
 * @method static self separated()
 * @method static self divorced()
 * @method static self deFacto()
 * @method static self widowed()
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isSeparated(int|string $value = null)
 * @method static bool isDivorced(int|string $value = null)
 * @method static bool isDeFacto(int|string $value = null)
 * @method static bool isWidowed(int|string $value = null)
 */
class MaritalStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiMaritalStatus::single()->value => static::single()->value,
            NodifiMaritalStatus::married()->value => static::married()->value,
            NodifiMaritalStatus::separated()->value => static::separated()->value,
            NodifiMaritalStatus::divorced()->value => static::divorced()->value,
            NodifiMaritalStatus::deFacto()->value => static::deFacto()->value,
            NodifiMaritalStatus::widowed()->value => static::widowed()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiMaritalStatus::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'single' => 'single',
            'married' => 'married',
            'separated' => 'separated',
            'divorced' => 'divorced',
            'deFacto' => 'de facto',
            'widowed' => 'widowed',
            'student' => 'student',
            'retired' => 'retired',
            'unemployed' => 'unemployed',
        ];
    }
}
