<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\PersonalLoanReason as NodifiPersonalLoanReason;
use Spatie\Enum\Enum;

/**
 * @method static self debtConsolidation()
 * @method static self newCar()
 * @method static self usedCar()
 * @method static self homeImprovement()
 * @method static self medical()
 * @method static self travel()
 * @method static self educational()
 * @method static self wedding()
 * @method static self taxDebt()
 * @method static self personalInvestment()
 * @method static self gapFinance()
 * @method static self motorbike()
 * @method static self boat()
 * @method static self caravan()
 * @method static self trailer()
 * @method static self homeFurnishing()
 * @method static self solarAndRenewableEnergy()
 * @method static self vehicleMaintenance()
 * @method static bool isDebtConsolidation(int|string $value = null)
 * @method static bool isNewCar(int|string $value = null)
 * @method static bool isUsedCar(int|string $value = null)
 * @method static bool isHomeImprovement(int|string $value = null)
 * @method static bool isMedical(int|string $value = null)
 * @method static bool isTravel(int|string $value = null)
 * @method static bool isEducational(int|string $value = null)
 * @method static bool isWedding(int|string $value = null)
 * @method static bool isTaxDebt(int|string $value = null)
 * @method static bool isPersonalInvestment(int|string $value = null)
 * @method static bool isGapFinance(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isBoat(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isHomeFurnishing(int|string $value = null)
 * @method static bool isSolarAndRenewableEnergy(int|string $value = null)
 * @method static bool isVehicleMaintenance(int|string $value = null)
 */
class Purpose extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiPersonalLoanReason::debtConsolidation()->value => static::debtConsolidation()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::newCar()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::usedCar()->value,
            NodifiPersonalLoanReason::homeImprovements()->value => static::homeImprovement()->value,
            NodifiPersonalLoanReason::medicalExpenses()->value => static::medical()->value,
            NodifiPersonalLoanReason::travel()->value => static::travel()->value,
            NodifiPersonalLoanReason::education()->value => static::educational()->value,
            NodifiPersonalLoanReason::wedding()->value => static::wedding()->value,
            NodifiPersonalLoanReason::taxDebt()->value => static::taxDebt()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::motorbike()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::boat()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::caravan()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::trailer()->value,
            NodifiPersonalLoanReason::furnitureandAppliances()->value => static::homeFurnishing()->value,
            NodifiPersonalLoanReason::solarEnergy()->value => static::solarAndRenewableEnergy()->value,
            NodifiPersonalLoanReason::vehicleRepairs()->value => static::vehicleMaintenance()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiPersonalLoanReason::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'debtConsolidation' => 'debt consolidation',
            'newCar' => 'new car',
            'usedCar' => 'used car',
            'homeImprovement' => 'home improvement',
            'medical' => 'medical',
            'travel' => 'travel',
            'educational' => 'educational',
            'wedding' => 'wedding',
            'taxDebt' => 'tax debt',
            'personalInvestment' => 'personal investment',
            'gapFinance' => 'gap finance',
            'motorbike' => 'motorbike',
            'boat' => 'boat',
            'caravan' => 'caravan',
            'trailer' => 'trailer',
            'homeFurnishing' => 'home furnishing',
            'solarAndRenewableEnergy' => 'solar and renewable energy',
            'vehicleMaintenance' => 'vehicle maintenance',
        ];
    }
}
