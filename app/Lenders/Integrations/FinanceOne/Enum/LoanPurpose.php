<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use Spatie\Enum\Enum;

/**
 * @method static self motorVehicle()
 * @method static self watercraft()
 * @method static self motorBike()
 * @method static self caravan()
 * @method static self camperTrailer()
 * @method static self trailer()
 * @method static self tractor()
 * @method static self forklift()
 * @method static self plantAndEquipment()
 * @method static self truck()
 * @method static self other()
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isWatercraft(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isCampertrailer(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isTractor(int|string $value = null)
 * @method static bool isForklift(int|string $value = null)
 * @method static bool isPlantandequipment(int|string $value = null)
 * @method static bool isTruck(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class LoanPurpose extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            PurchaseKind::motorVehicle()->value => static::motorVehicle()->value,
            PurchaseKind::boatMoared()->value => static::watercraft()->value,
            PurchaseKind::boatTrailered()->value => static::watercraft()->value,
            PurchaseKind::camperTrailer()->value => static::camperTrailer()->value,
            PurchaseKind::caravan()->value => static::caravan()->value,
            PurchaseKind::horseFloat()->value => static::trailer()->value,
            PurchaseKind::jetski()->value => static::watercraft()->value,
            PurchaseKind::lightTrailer()->value => static::trailer()->value,
            PurchaseKind::marineEngine()->value => static::watercraft()->value,
            PurchaseKind::motorbikeRoadRegistered()->value => static::motorBike()->value,
            PurchaseKind::motorhome()->value => static::caravan()->value,
            PurchaseKind::trailBikeUnregistered()->value => static::motorBike()->value,
            PurchaseKind::bus()->value => static::other()->value,
            PurchaseKind::crane()->value => static::other()->value,
            PurchaseKind::primeMover()->value => static::truck()->value,
            PurchaseKind::rigidTruck45t()->value => static::truck()->value,
            PurchaseKind::trailerTruck()->value => static::trailer()->value,
            PurchaseKind::agriculturalMachinery()->value => static::tractor()->value,
            PurchaseKind::yellowGoods()->value => static::tractor()->value,
            PurchaseKind::computerHardware()->value => static::plantAndEquipment()->value,
            PurchaseKind::industrialPlantLathesEtc()->value => static::plantAndEquipment()->value,
            PurchaseKind::materialHandlingForkLiftsEtc()->value => static::plantAndEquipment()->value,
            PurchaseKind::medicalEquipment()->value => static::plantAndEquipment()->value,
            PurchaseKind::officeEquipmentCopiersEtc()->value => static::plantAndEquipment()->value,
            PurchaseKind::otherNotListed()->value => static::other()->value,
            PurchaseKind::POSSystems()->value => static::plantAndEquipment()->value,
            PurchaseKind::solarEquipment()->value => static::plantAndEquipment()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return PurchaseKind::class;
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'motorVehicle' => 'motor_vehicle',
            'motorBike' => 'motor_bike',
            'camperTrailer' => 'camper_trailer',
            'plantAndEquipment' => 'plant_and_equipment',
        ];
    }
}
