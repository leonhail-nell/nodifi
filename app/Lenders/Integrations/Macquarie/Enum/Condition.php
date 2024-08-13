<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Condition as NodifiCondition;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self new()
 * @method static self used()
 * @method static self demo()
 * @method static bool isNew(int|string $value = null)
 * @method static bool isUsed(int|string $value = null)
 * @method static bool isDemo(int|string $value = null)
 */
class Condition extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiCondition::new()->value => static::new()->value,
            NodifiCondition::used()->value => static::used()->value,
            NodifiCondition::demo()->value => static::demo()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'new' => 'NEW',
            'used' => 'USED',
            'demo' => 'DEMO',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiCondition::class;
    }
}
