<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Enum;

use App\Models\Application\Person;
use Spatie\Enum\Enum;

/**
 * @method static self auNzCitizen()
 * @method static self auPermanentResident(),
 * @method static self onVisa()
 * @method static bool isAuNzCitizen(int|string $value = null)
 * @method static bool isAuPermanentResident(int|string $value = null),
 * @method static bool isOnVisa(int|string $value = null)
 */
class VisaStatus extends Enum
{
    public static function fromPerson(Person $person): ?VisaStatus
    {
        return static::tryFrom(data_get($person, 'lender_plenti_residency'));
    }
}
