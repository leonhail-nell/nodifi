<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as NodifiPurchase;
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
            NodifiPersonalLoanReason::repairs()->value => static::homeImprovement()->value,
            NodifiPersonalLoanReason::medicalExpenses()->value => static::medical()->value,
            NodifiPersonalLoanReason::travel()->value => static::travel()->value,
            NodifiPersonalLoanReason::education()->value => static::educational()->value,
            NodifiPersonalLoanReason::wedding()->value => static::wedding()->value,
            NodifiPersonalLoanReason::funeralExpenses()->value => static::wedding()->value,
            NodifiPersonalLoanReason::taxDebt()->value => static::taxDebt()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::motorbike()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::boat()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::caravan()->value,
            NodifiPersonalLoanReason::motorOrLeisureVehicle()->value => static::trailer()->value,
            NodifiPersonalLoanReason::furnitureandAppliances()->value => static::homeFurnishing()->value,
            NodifiPersonalLoanReason::solarEnergy()->value => static::solarAndRenewableEnergy()->value,
            NodifiPurchase::motorVehicle()->value => static::usedCar()->value,
            NodifiPurchase::boatMoared()->value => static::boat()->value,
            NodifiPurchase::boatTrailered()->value => static::boat()->value,
            NodifiPurchase::camperTrailer()->value => static::caravan()->value,
            NodifiPurchase::caravan()->value => static::caravan()->value,
            NodifiPurchase::horseFloat()->value => static::trailer()->value,
            NodifiPurchase::jetski()->value => static::boat()->value,
            NodifiPurchase::lightTrailer()->value => static::trailer()->value,
            NodifiPurchase::marineEngine()->value => static::boat()->value,
            NodifiPurchase::motorbikeRoadRegistered()->value => static::motorbike()->value,
            NodifiPurchase::motorhome()->value => static::caravan()->value,
            NodifiPurchase::trailBikeUnregistered()->value => static::motorbike()->value,
        ];
    }

    public static function fromPurchaseKind(NodifiPurchase|string|null $purchaseKind, bool|null $new): ?Enum
    {
        if (NodifiPurchase::tryFrom($purchaseKind)->equals(NodifiPurchase::motorVehicle()) && $new) {
            return static::newCar();
        }

        return static::fromNodifi($purchaseKind);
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
            'taxDebt' => 'tax debt',
            'personalInvestment' => 'personal investment',
            'gapFinance' => 'gap finance',
            'homeFurnishing' => 'home furnishing',
            'solarAndRenewableEnergy' => 'solar and renewable energy',
            'vehicleMaintenance' => 'vehicle maintenance',
        ];
    }
}
