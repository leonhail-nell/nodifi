<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\MaritalStatus as NodifiMaritalStatus;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self single()
 * @method static self married()
 * @method static self defacto()
 * @method static bool isSingle(int|string $value = null)
 * @method static bool isMarried(int|string $value = null)
 * @method static bool isDefacto(int|string $value = null)
 */
class MaritalStatus extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiMaritalStatus::single()->value => static::single()->value,
            NodifiMaritalStatus::married()->value => static::married()->value,
            NodifiMaritalStatus::deFacto()->value => static::defacto()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'single' => 'SINGLE',
            'married' => 'MARRIED',
            'defacto' => 'DEFACTO',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiMaritalStatus::class;
    }
}
