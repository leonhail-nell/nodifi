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
 * @method static self realEstateEstablished()
 * @method static self apartmentUnitFlat()
 * @method static self displayHome()
 * @method static self duplex()
 * @method static self fullyDetachedHouse()
 * @method static self hobbyFarm()
 * @method static self kitHome()
 * @method static self semiDetachedHouse()
 * @method static self servicedApartment()
 * @method static self townhouse()
 * @method static self vacantLand()
 * @method static self commercialInvestment()
 * @method static self realEstateConstruction()
 * @method static self insurance()
 * @method static self warranty()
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
 * @method static bool isRealEstateEstablished(int|string $value = null)
 * @method static bool isApartmentUnitFlat(int|string $value = null)
 * @method static bool isDisplayHome(int|string $value = null)
 * @method static bool isDuplex(int|string $value = null)
 * @method static bool isFullyDetachedHouse(int|string $value = null)
 * @method static bool isHobbyFarm(int|string $value = null)
 * @method static bool isKitHome(int|string $value = null)
 * @method static bool isSemiDetachedHouse(int|string $value = null)
 * @method static bool isServicedApartment(int|string $value = null)
 * @method static bool isTownhouse(int|string $value = null)
 * @method static bool isVacantLand(int|string $value = null)
 * @method static bool isCommercialInvestment(int|string $value = null)
 * @method static bool isRealEstateConstruction(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isWarranty(int|string $value = null)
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

    public function isPolicy(): bool
    {
        return $this->isInsurance() || $this->isWarranty();
    }

    public function hasVin(): bool
    {
        return in_array($this->value, [
            self::motorVehicle(),
            self::camperTrailer(),
            self::caravan(),
            self::horseFloat(),
            self::lightTrailer(),
            self::motorbikeRoadRegistered(),
            self::motorhome(),
            self::bus(),
            self::crane(),
            self::primeMover(),
            self::rigidTruck45t(),
            self::trailerTruck(),
            self::agriculturalMachinery(),
        ]);
    }

    public function hasHin(): bool
    {
        return in_array($this->value, [
            self::boatMoared(),
            self::boatTrailered(),
            self::jetski(),
        ]);
    }

    public function hasEngineNumber(): bool
    {
        return in_array($this->value, [
            self::marineEngine(),
        ]);
    }

    public function hasSerialNumber(): bool
    {
        return in_array($this->value, [
            self::trailBikeUnregistered(),
            self::computerHardware(),
            self::industrialPlantLathesEtc(),
            self::materialHandlingForkLiftsEtc(),
            self::medicalEquipment(),
            self::officeEquipmentCopiersEtc(),
            self::otherEquipment(),
            self::POSSystems(),
            self::solarEquipment(),
            self::yellowGoods(),
        ]);
    }

    public function isRealEstate(): bool
    {
        return in_array($this->value, [
            self::realEstateEstablished(),
            self::realEstateConstruction(),
            self::apartmentUnitFlat(),
            self::displayHome(),
            self::duplex(),
            self::fullyDetachedHouse(),
            self::hobbyFarm(),
            self::kitHome(),
            self::semiDetachedHouse(),
            self::servicedApartment(),
            self::townhouse(),
            self::vacantLand(),
            self::commercialInvestment(),
        ]);
    }

    public function hasRegistrationNumber(): bool
    {
        return in_array($this->value, [
            self::motorVehicle(),
            self::camperTrailer(),
            self::caravan(),
            self::horseFloat(),
            self::lightTrailer(),
            self::motorbikeRoadRegistered(),
            self::motorhome(),
            self::bus(),
            self::crane(),
            self::primeMover(),
            self::rigidTruck45t(),
            self::trailerTruck(),
            self::agriculturalMachinery(),
            self::boatMoared(),
            self::boatTrailered(),
            self::jetski(),
            self::yellowGoods(),
        ]);
    }
}
