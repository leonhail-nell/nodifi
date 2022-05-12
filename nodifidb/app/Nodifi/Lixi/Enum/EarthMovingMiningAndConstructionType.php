<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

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
 * @method static self isConcreteEquipment(int|string $value = null)
 * @method static self isConveyor(int|string $value = null)
 * @method static self isCrushingScreening(int|string $value = null)
 * @method static self isDozer(int|string $value = null)
 * @method static self isDrillRig(int|string $value = null)
 * @method static self isExcavatorFaceShovel(int|string $value = null)
 * @method static self isForestry(int|string $value = null)
 * @method static self isGrader(int|string $value = null)
 * @method static self isLoader(int|string $value = null)
 * @method static self isOffHighwayTruck(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isRoadMaintenance(int|string $value = null)
 * @method static self isRollerCompacting(int|string $value = null)
 * @method static self isScraper(int|string $value = null)
 * @method static self isSweepingCleaning(int|string $value = null)
 * @method static self isTrenching(int|string $value = null)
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
