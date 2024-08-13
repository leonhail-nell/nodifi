<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self additional()
 * @method static self replacement()
 * @method static bool isAdditional(int|string $value = null)
 * @method static bool isReplacement(int|string $value = null)
 */
class ReplacementStatus extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            //
        ];
    }

    protected static function values(): array
    {
        return [
            'additional' => 'ADDITIONAL',
            'replacement' => 'REPLACEMENT',
        ];
    }

    public function nodifiEnum(): string
    {
        return '';
    }
}
