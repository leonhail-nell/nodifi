<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\IncomeSituation as NodifiIncomeSituation;
use Spatie\Enum\Enum;

/**
 * @method static self current()
 * @method static self previous()
 * @method static self secondary()
 * @method static bool isCurrent(int|string $value = null)
 * @method static bool isPrevious(int|string $value = null)
 * @method static bool isSecondary(int|string $value = null)
 */
class IncomeStatus extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiIncomeSituation::current()->value => static::current()->value,
            NodifiIncomeSituation::secondary()->value => static::current()->value,
            NodifiIncomeSituation::previous()->value => static::previous()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiIncomeSituation::class;
    }

    protected static function values(): array
    {
        return [
            'current' => 'Current',
            'previous' => 'Previous',
            'secondary' => 'Secondary',
        ];
    }
}
