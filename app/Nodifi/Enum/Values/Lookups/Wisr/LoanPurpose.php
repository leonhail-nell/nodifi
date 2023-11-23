<?php

namespace App\Nodifi\Enum\Values\Lookups\Wisr;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Spatie\Enum\Enum;

/**
 * @method static self consolidation()
 * @method static self motorBike()
 * @method static self trailer()
 * @method static self car()
 * @method static self caravan()
 * @method static self lightCommercialVehicle()
 * @method static self marinecraft()
 * @method static self homeImprovements()
 * @method static self gapFinance()
 * @method static bool isConsolidation(int|string $value = null)
 * @method static bool isMotorBike(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isCar(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isLightCommercialVehicle(int|string $value = null)
 * @method static bool isMarinecraft(int|string $value = null)
 * @method static bool isHomeImprovements(int|string $value = null)
 * @method static bool isGapFinance(int|string $value = null)
 */
class LoanPurpose extends Enum implements Nodifiable
{
    use MapsToLender;

    protected static function labels(): array
    {
        return [
            'homeImprovements' => 'home-improvements',
            'gapFinance' => 'gap-finance',
        ];
    }

    public static function map(): array
    {
        return [
            PersonalLoanReason::debtConsolidation()->value => static::consolidation()->value,
            PersonalLoanReason::motorOrLeisureVehicle()->value => static::car()->value,
            PersonalLoanReason::homeImprovements()->value => static::homeImprovements()->value,
            PersonalLoanReason::repairs()->value => static::homeImprovements()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return PersonalLoanReason::class;
    }

    protected static function values(): array
    {
        return [
            'homeImprovements' => 'home-improvements',
            'gapFinance' => 'gap-finance',
        ];
    }
}
