<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self amendment()
 * @method static self creation()
 * @method static self discharge()
 *
 * @method static self isAmendment(int|string $value = null)
 * @method static self isCreation(int|string $value = null)
 * @method static self isDischarge(int|string $value = null)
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
