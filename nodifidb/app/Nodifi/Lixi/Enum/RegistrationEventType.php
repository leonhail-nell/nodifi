<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self amendment()
 * @method static self creation()
 * @method static self discharge()
 *
 * @method static bool isAmendment(int|string $value = null)
 * @method static bool isCreation(int|string $value = null)
 * @method static bool isDischarge(int|string $value = null)
 */
class RegistrationEventType extends Enum
{
    protected static function values(): array
    {
        return [
            'amendment' => 'Amendment',
            'creation' => 'Creation',
            'discharge' => 'Discharge',
        ];
    }
}
