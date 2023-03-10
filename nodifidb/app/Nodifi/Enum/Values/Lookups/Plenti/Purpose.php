<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Values\Lookups\Plenti;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self car()
 * @method static self debtConsolidation()
 * @method static self funeralExpenses()
 * @method static self homeImprovement()
 * @method static self medicalDental()
 * @method static self other()
 * @method static self repairs()
 * @method static self solarBattery()
 * @method static self wedding()
 * @method static bool isCar(int|string $value = null)
 * @method static bool isDebtConsolidation(int|string $value = null)
 * @method static bool isFuneralExpenses(int|string $value = null)
 * @method static bool isHomeImprovement(int|string $value = null)
 * @method static bool isMedicalDental(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRepairs(int|string $value = null)
 * @method static bool isSolarBattery(int|string $value = null)
 * @method static bool isWedding(int|string $value = null)
 */
class Purpose extends Lookup
{
    public static function fromNodifi($enum = null): Purpose
    {
        return parent::fromNodifi($enum) ?? Purpose::other();
    }
}
