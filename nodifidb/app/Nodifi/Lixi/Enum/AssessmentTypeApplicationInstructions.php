<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self full()
 * @method static self indicative()
 * @method static self quote()
 *
 * @method static bool isFull(int|string $value = null)
 * @method static bool isIndicative(int|string $value = null)
 * @method static bool isQuote(int|string $value = null)
 */
class AssessmentTypeApplicationInstructions extends Enum
{
    protected static function values(): array
    {
        return [
            'full' => 'Full',
            'indicative' => 'Indicative',
            'quote' => 'Quote',
        ];
    }
}
