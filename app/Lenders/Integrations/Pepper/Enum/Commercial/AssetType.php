<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Commercial;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Purchase;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self agriculturalMachine()
 * @method static self buses9()
 * @method static self businessFitOuts()
 * @method static self caravan()
 * @method static self commercialSolarEquipment()
 * @method static self commercialTractor()
 * @method static self compressor()
 * @method static self computerSystems()
 * @method static self constructionEquipment()
 * @method static self constructionMachine()
 * @method static self dentalChairOrEquipment()
 * @method static self earthMovingMachine()
 * @method static self excavator()
 * @method static self forklift()
 * @method static self garbageTruck()
 * @method static self generator()
 * @method static self harvester()
 * @method static self medicalEquipment()
 * @method static self motorbike()
 * @method static self motorvehicle()
 * @method static self otherBusinessEquipment()
 * @method static self otherGreenMachines()
 * @method static self otherHeavyCommercialTransport()
 * @method static self otherYellowMachine()
 * @method static self photocopiers()
 * @method static self rigidTruck()
 * @method static self streetSweeper()
 * @method static self trailer()
 * @method static self xRayEquipment()
 * @method static bool isAgriculturalMachine(int|string $value = null)
 * @method static bool isBuses9(int|string $value = null)
 * @method static bool isBusinessFitOuts(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isCommercialSolarEquipment(int|string $value = null)
 * @method static bool isCommercialTractor(int|string $value = null)
 * @method static bool isCompressor(int|string $value = null)
 * @method static bool isComputerSystems(int|string $value = null)
 * @method static bool isConstructionEquipment(int|string $value = null)
 * @method static bool isConstructionMachine(int|string $value = null)
 * @method static bool isDentalChairOrEquipment(int|string $value = null)
 * @method static bool isEarthMovingMachine(int|string $value = null)
 * @method static bool isExcavator(int|string $value = null)
 * @method static bool isForklift(int|string $value = null)
 * @method static bool isGarbageTruck(int|string $value = null)
 * @method static bool isGenerator(int|string $value = null)
 * @method static bool isHarvester(int|string $value = null)
 * @method static bool isMedicalEquipment(int|string $value = null)
 * @method static bool isMotorbike(int|string $value = null)
 * @method static bool isMotorvehicle(int|string $value = null)
 * @method static bool isOtherBusinessEquipment(int|string $value = null)
 * @method static bool isOtherGreenMachines(int|string $value = null)
 * @method static bool isOtherHeavyCommercialTransport(int|string $value = null)
 * @method static bool isOtherYellowMachine(int|string $value = null)
 * @method static bool isPhotocopiers(int|string $value = null)
 * @method static bool isRigidTruck(int|string $value = null)
 * @method static bool isStreetSweeper(int|string $value = null)
 * @method static bool isTrailer(int|string $value = null)
 * @method static bool isXRayEquipment(int|string $value = null)
 */
class AssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Purchase::motorVehicle()->value => static::motorvehicle()->value,
            Purchase::motorbikeRoadRegistered()->value => static::motorbike()->value,
            Purchase::trailBikeUnregistered()->value => static::motorbike()->value,
            Purchase::motorhome()->value => static::caravan()->value,
            Purchase::camperTrailer()->value => static::caravan()->value,
            Purchase::caravan()->value => static::caravan()->value,
            Purchase::lightTrailer()->value => static::trailer()->value,
            Purchase::bus()->value => static::buses9()->value,
            Purchase::crane()->value => static::constructionMachine()->value,
            Purchase::primeMover()->value => static::earthMovingMachine()->value,
            Purchase::rigidTruck45t()->value => static::rigidTruck()->value,
            Purchase::trailerTruck()->value => static::trailer()->value,
            Purchase::agriculturalMachinery()->value => static::agriculturalMachine()->value,
            Purchase::yellowGoods()->value => static::otherYellowMachine()->value,
            Purchase::materialHandlingForkLiftsEtc()->value => static::forklift()->value,
            Purchase::horseFloat()->value => static::trailer()->value,
            Purchase::industrialPlantLathesEtc()->value => static::agriculturalMachine()->value,
            Purchase::medicalEquipment()->value => static::medicalEquipment()->value,
            Purchase::computerHardware()->value => static::computerSystems()->value,
            Purchase::officeEquipmentCopiersEtc()->value => static::photocopiers()->value,
            Purchase::otherNotListed()->value => static::otherBusinessEquipment()->value,
            Purchase::POSSystems()->value => static::otherBusinessEquipment()->value,
            Purchase::solarEquipment()->value => static::commercialSolarEquipment()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Purchase::class;
    }

    protected static function values(): array
    {
        return [
            'motorvehicle' => 'MOTORVEHICLE',
            'caravan' => 'CARAVAN',
            'motorbike' => 'MOTORBIKE',
            'agriculturalMachine' => 'AGRICULTURAL MACHINE',
            'buses9' => 'BUSES (9+)',
            'constructionMachine' => 'CONSTRUCTION MACHINE',
            'earthMovingMachine' => 'EARTH MOVING MACHINE',
            'excavator' => 'EXCAVATOR',
            'forklift' => 'FORKLIFT',
            'garbageTruck' => 'GARBAGE TRUCK',
            'harvester' => 'HARVESTER',
            'otherGreenMachines' => 'OTHER GREEN MACHINES',
            'otherHeavyCommercialTransport' => 'OTHER HEAVY COMMERCIAL TRANSPORT',
            'otherYellowMachine' => 'OTHER YELLOW MACHINE',
            'rigidTruck' => 'RIGID TRUCK',
            'streetSweeper' => 'STREET SWEEPER',
            'trailer' => 'TRAILER',
            'commercialTractor' => 'COMMERCIAL TRACTOR',
            'commercialSolarEquipment' => 'COMMERCIAL SOLAR EQUIPMENT',
            'compressor' => 'COMPRESSOR',
            'constructionEquipment' => 'CONSTRUCTION EQUIPMENT',
            'dentalChairOrEquipment' => 'DENTAL CHAIR &/OR EQUIPMENT',
            'generator' => 'GENERATOR',
            'medicalEquipment' => 'MEDICAL EQUIPMENT',
            'xRayEquipment' => 'X RAY EQUIPMENT',
            'businessFitOuts' => 'BUSINESS FIT OUTS',
            'computerSystems' => 'COMPUTER SYSTEMS',
            'otherBusinessEquipment' => 'OTHER BUSINESS EQUIPMENT',
            'photocopiers' => 'PHOTOCOPIERS',
        ];
    }
}
