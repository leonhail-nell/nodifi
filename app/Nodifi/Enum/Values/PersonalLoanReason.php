<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self debtConsolidation()
 * @method static self education()
 * @method static self funeralExpenses()
 * @method static self furnitureandAppliances()
 * @method static self homeImprovements()
 * @method static self medicalExpenses()
 * @method static self motorOrLeisureVehicle()
 * @method static self other()
 * @method static self solarEnergy()
 * @method static self taxDebt()
 * @method static self travel()
 * @method static self repairs()
 * @method static self vehicleRepairs()
 * @method static self wedding()
 * @method static self vehicleRepairs()
 * @method static bool isDebtConsolidation(int|string $value = null)
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isFuneralExpenses(int|string $value = null)
 * @method static bool isFurnitureandAppliances(int|string $value = null)
 * @method static bool isHomeImprovements(int|string $value = null)
 * @method static bool isMedicalExpenses(int|string $value = null)
 * @method static bool isMotorOrLeisureVehicle(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isSolarEnergy(int|string $value = null)
 * @method static bool isTaxDebt(int|string $value = null)
 * @method static bool isTravel(int|string $value = null)
 * @method static bool isRepairs(int|string $value = null)
 * @method static bool isVehicleRepairs(int|string $value = null)
 * @method static bool isWedding(int|string $value = null)
 * @method static bool isVehicleRepairs(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class PersonalLoanReason extends Value
{
    use TriesFromNull;

    public static function fromLixi(?string $loanPurpose): ?PersonalLoanReason
    {
        if (blank($loanPurpose)) {
            return null;
        }

        if ($reason = static::fromLoanOptions($loanPurpose)) {
            return $reason;
        }

        return self::other();
    }

    public static function fromLoanOptions(string $loanPurpose): ?PersonalLoanReason
    {
        return match ($loanPurpose) {
            'Debt Consolidation' => self::debtConsolidation(),
            'Wedding Expenses' => self::wedding(),
            'Education Expenses' => self::education(),
            'Medical Expenses' => self::medicalExpenses(),
            'Purchase Vehicle' => self::motorOrLeisureVehicle(),
            'Holiday Expenses' => self::travel(),
            'Home Improvements' => self::homeImprovements(),
            'Consumer Goods' => self::furnitureandAppliances(),
            'Other' => self::other(),
            default => null,
        };
    }
}
