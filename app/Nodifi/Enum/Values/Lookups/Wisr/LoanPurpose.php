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
 * @method static self electricVehicle()
 * @method static self smallBusiness()
 * @method static self homeContents()
 * @method static self medical()
 * @method static self education()
 * @method static self debtsPrivate()
 * @method static self shares()
 * @method static self holiday()
 * @method static self wedding()
 * @method static self legal()
 * @method static self funeral()
 * @method static self tax()
 * @method static bool isConsolidation(int|string $value = null)
 * @method static bool isMotorBike(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isCar(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isLightCommercialVehicle(int|string $value = null)
 * @method static bool isMarinecraft(int|string $value = null)
 * @method static bool isHomeImprovements(int|string $value = null)
 * @method static bool isGapFinance(int|string $value = null)
 * @method static bool isElectricVehicle(int|string $value = null)
 * @method static bool isSmallBusiness(int|string $value = null)
 * @method static bool isHomeContents(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isEducation(int|string $value = null)
 * @method static bool isDebtsPrivate(int|string $value = null)
 * @method static bool isShares(int|string $value = null)
 * @method static bool isHoliday(int|string $value = null)
 * @method static bool isWedding(int|string $value = null)
 * @method static bool isLegal(int|string $value = null)
 * @method static bool isFuneral(int|string $value = null)
 * @method static bool isTax(int|string $value = null)
 */
class LoanPurpose extends Enum implements Nodifiable
{
    use MapsToLender;

    protected static function labels(): array
    {
        return [
            'homeImprovements' => 'home-improvements',
            'gapFinance' => 'gap-finance',
            'homeContents' => 'home-contents',
        ];
    }

    public static function map(): array
    {
        return [
            PersonalLoanReason::debtConsolidation()->value => static::consolidation()->value,
            PersonalLoanReason::education()->value => static::education()->value,
            PersonalLoanReason::funeralExpenses()->value => static::funeral()->value,
            PersonalLoanReason::furnitureandAppliances()->value => static::homeContents()->value,
            PersonalLoanReason::homeImprovements()->value => static::homeImprovements()->value,
            PersonalLoanReason::medicalExpenses()->value => static::medical()->value,
            PersonalLoanReason::other()->value => static::homeImprovements()->value,
            PersonalLoanReason::solarEnergy()->value => static::homeImprovements()->value,
            PersonalLoanReason::taxDebt()->value => static::tax()->value,
            PersonalLoanReason::travel()->value => static::holiday()->value,
            PersonalLoanReason::repairs()->value => static::homeImprovements()->value,
            PersonalLoanReason::wedding()->value => static::wedding()->value,
            PersonalLoanReason::motorOrLeisureVehicle()->value => static::car()->value,
            PersonalLoanReason::vehicleRepairs()->value => static::car()->value,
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
            'homeContents' => 'home-contents',
        ];
    }
}
