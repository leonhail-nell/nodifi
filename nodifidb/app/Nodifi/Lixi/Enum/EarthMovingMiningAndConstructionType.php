<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self concreteEquipment()
 * @method static self conveyor()
 * @method static self crushingScreening()
 * @method static self dozer()
 * @method static self drillRig()
 * @method static self excavatorFaceShovel()
 * @method static self forestry()
 * @method static self grader()
 * @method static self loader()
 * @method static self offHighwayTruck()
 * @method static self other()
 * @method static self roadMaintenance()
 * @method static self rollerCompacting()
 * @method static self scraper()
 * @method static self sweepingCleaning()
 * @method static self trenching()
 *
 * @method static bool isConcreteEquipment(int|string $value = null)
 * @method static bool isConveyor(int|string $value = null)
 * @method static bool isCrushingScreening(int|string $value = null)
 * @method static bool isDozer(int|string $value = null)
 * @method static bool isDrillRig(int|string $value = null)
 * @method static bool isExcavatorFaceShovel(int|string $value = null)
 * @method static bool isForestry(int|string $value = null)
 * @method static bool isGrader(int|string $value = null)
 * @method static bool isLoader(int|string $value = null)
 * @method static bool isOffHighwayTruck(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isRoadMaintenance(int|string $value = null)
 * @method static bool isRollerCompacting(int|string $value = null)
 * @method static bool isScraper(int|string $value = null)
 * @method static bool isSweepingCleaning(int|string $value = null)
 * @method static bool isTrenching(int|string $value = null)
 */
class EarthMovingMiningAndConstructionType extends Enum
{
    protected static function values(): array
    {
        return [
            'concreteEquipment' => 'Concrete Equipment',
            'conveyor' => 'Conveyor',
            'crushingScreening' => 'Crushing / Screening',
            'dozer' => 'Dozer',
            'drillRig' => 'Drill Rig',
            'excavatorFaceShovel' => 'Excavator / Face Shovel',
            'forestry' => 'Forestry',
            'grader' => 'Grader',
            'loader' => 'Loader',
            'offHighwayTruck' => 'Off Highway Truck',
            'other' => 'Other',
            'roadMaintenance' => 'Road Maintenance',
            'rollerCompacting' => 'Roller / Compacting',
            'scraper' => 'Scraper',
            'sweepingCleaning' => 'Sweeping / Cleaning',
            'trenching' => 'Trenching',
        ];
    }
}
