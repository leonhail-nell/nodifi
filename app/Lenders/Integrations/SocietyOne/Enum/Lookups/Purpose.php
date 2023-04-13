<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\SocietyOne\Enum\Lookups;

use App\Nodifi\Enum\Values\Lookups\Lookup;

/**
 * @method static self buyOrRefinanceaVehicle()
 * @method static self educationExpenses()
 * @method static self holiday()
 * @method static self homeImprovement()
 * @method static self medicalExpenses()
 * @method static self otherPurposes()
 * @method static self payOffCreditCardsOrLoans()
 * @method static self solarAndRenewableEnergy()
 * @method static self wedding()
 * @method static bool isBuyOrRefinanceaVehicle(int|string $value = null)
 * @method static bool isEducationExpenses(int|string $value = null)
 * @method static bool isHoliday(int|string $value = null)
 * @method static bool isHomeImprovement(int|string $value = null)
 * @method static bool isMedicalExpenses(int|string $value = null)
 * @method static bool isOtherPurposes(int|string $value = null)
 * @method static bool isPayOffCreditCardsOrLoans(int|string $value = null)
 * @method static bool isSolarAndRenewableEnergy(int|string $value = null)
 * @method static bool isWedding(int|string $value = null)
 */
class Purpose extends Lookup
{
    public static function fromNodifi($enum = null): Purpose
    {
        return parent::fromNodifi($enum) ?? Purpose::otherPurposes();
    }
}
