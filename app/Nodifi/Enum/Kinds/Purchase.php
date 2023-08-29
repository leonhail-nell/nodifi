<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self POSSystems()
 * @method static self agriculturalMachinery()
 * @method static self boatMoared()
 * @method static self boatTrailered()
 * @method static self bus()
 * @method static self camperTrailer()
 * @method static self caravan()
 * @method static self computerHardware()
 * @method static self crane()
 * @method static self heavyVehicles()
 * @method static self horseFloat()
 * @method static self industrialPlantLathesEtc()
 * @method static self jetski()
 * @method static self leisureGoods()
 * @method static self lightTrailer()
 * @method static self marineEngine()
 * @method static self materialHandlingForkLiftsEtc()
 * @method static self horseFloat()
 * @method static self industrialPlantLathesEtc()
 * @method static self medicalEquipment()
 * @method static self motorVehicle()
 * @method static self motorbikeRoadRegistered()
 * @method static self motorhome()
 * @method static self officeEquipmentCopiersEtc()
 * @method static self otherEquipment()
 * @method static self otherNotListed()
 * @method static self primeMover()
 * @method static self purchase()
 * @method static self rigidTruck45t()
 * @method static self solarEquipment()
 * @method static self trailBikeUnregistered()
 * @method static self trailerTruck()
 * @method static self yellowGoods()
 * @method static bool isAgriculturalMachinery(int|string $value = null)
 * @method static bool isBoatMoared(int|string $value = null)
 * @method static bool isBoatTrailered(int|string $value = null)
 * @method static bool isBus(int|string $value = null)
 * @method static bool isCamperTrailer(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isComputerHardware(int|string $value = null)
 * @method static bool isCrane(int|string $value = null)
 * @method static bool isHeavyVehicles(int|string $value = null)
 * @method static bool isHorseFloat(int|string $value = null)
 * @method static bool isIndustrialPlantLathesEtc(int|string $value = null)
 * @method static bool isJetski(int|string $value = null)
 * @method static bool isLeisureGoods(int|string $value = null)
 * @method static bool isLightTrailer(int|string $value = null)
 * @method static bool isMarineEngine(int|string $value = null)
 * @method static bool isMaterialHandlingForkLiftsEtc(int|string $value = null)
 * @method static bool isMedicalEquipment(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isMotorbikeRoadRegistered(int|string $value = null)
 * @method static bool isMotorhome(int|string $value = null)
 * @method static bool isOfficeEquipmentCopiersEtc(int|string $value = null)
 * @method static bool isOtherEquipment(int|string $value = null)
 * @method static bool isOtherNotListed(int|string $value = null)
 * @method static bool isPOSSystems(int|string $value = null)
 * @method static bool isPrimeMover(int|string $value = null)
 * @method static bool isRigidTruck45t(int|string $value = null)
 * @method static bool isSolarEquipment(int|string $value = null)
 * @method static bool isTrailBikeUnregistered(int|string $value = null)
 * @method static bool isTrailerTruck(int|string $value = null)
 * @method static bool isYellowGoods(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Purchase extends Kind
{
    protected static function values(): array
    {
        return [
            'agriculturalMachinery' => '9-22',
            'yellowGoods' => '9-24',
        ];
    }
}
