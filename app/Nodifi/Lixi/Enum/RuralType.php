<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self 8HectaresOrLess()
 * @method static self over40Hectares()
 * @method static self over8LessThan40Hectares()
 * @method static bool is8HectaresOrLess(int|string $value = null)
 * @method static bool isOver40Hectares(int|string $value = null)
 * @method static bool isOver8LessThan40Hectares(int|string $value = null)
 */
class RuralType extends Enum
{
    protected static function values(): array
    {
        return [
            '8HectaresorLess' => '8 Hectares or Less',
            'over40Hectares' => 'Over 40 Hectares',
            'over8LessThan40Hectares' => 'Over 8 Less than 40 Hectares',
        ];
    }
}
