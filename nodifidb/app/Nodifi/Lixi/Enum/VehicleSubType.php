<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self beaverTailTruck()
 * @method static self cabChassisTruck()
 * @method static self cableTrailer()
 * @method static self dogTrailer()
 * @method static self flatTopTrailer()
 * @method static self lightTruckUnder4andaHalfTonsGVM()
 * @method static self lowLoaderTrailer()
 * @method static self passenger()
 * @method static self plantTrailer()
 * @method static self primeMover()
 * @method static self refrigeratedTrailer()
 * @method static self skelTrailer()
 * @method static self sUV()
 * @method static self tautlinerTrailer()
 * @method static self tipperTruck()
 * @method static self trailerMountedCrane()
 * @method static self trailerMountedVacuumUnit()
 * @method static self traybackTruck()
 * @method static self truckMountedCrane()
 * @method static self utility()
 * @method static self vacuumTruck()
 * @method static self waterTruck()
 *
 * @method static self isBeaverTailTruck(int|string $value = null)
 * @method static self isCabChassisTruck(int|string $value = null)
 * @method static self isCableTrailer(int|string $value = null)
 * @method static self isDogTrailer(int|string $value = null)
 * @method static self isFlatTopTrailer(int|string $value = null)
 * @method static self isLightTruckUnder4andaHalfTonsGVM(int|string $value = null)
 * @method static self isLowLoaderTrailer(int|string $value = null)
 * @method static self isPassenger(int|string $value = null)
 * @method static self isPlantTrailer(int|string $value = null)
 * @method static self isPrimeMover(int|string $value = null)
 * @method static self isRefrigeratedTrailer(int|string $value = null)
 * @method static self isSkelTrailer(int|string $value = null)
 * @method static self isSUV(int|string $value = null)
 * @method static self isTautlinerTrailer(int|string $value = null)
 * @method static self isTipperTruck(int|string $value = null)
 * @method static self isTrailerMountedCrane(int|string $value = null)
 * @method static self isTrailerMountedVacuumUnit(int|string $value = null)
 * @method static self isTraybackTruck(int|string $value = null)
 * @method static self isTruckMountedCrane(int|string $value = null)
 * @method static self isUtility(int|string $value = null)
 * @method static self isVacuumTruck(int|string $value = null)
 * @method static self isWaterTruck(int|string $value = null)
 */
class VehicleSubType extends Enum
{
    protected static function values(): array
    {
        return [
            'beaverTailTruck' => 'Beaver Tail Truck',
            'cabChassisTruck' => 'Cab Chassis Truck',
            'cableTrailer' => 'Cable Trailer',
            'dogTrailer' => 'Dog Trailer',
            'flatTopTrailer' => 'Flat Top Trailer',
            'lightTruckUnder4andaHalfTonsGVM' => 'Light Truck Under 4 and a Half Tons GVM',
            'lowLoaderTrailer' => 'Low Loader Trailer',
            'passenger' => 'Passenger',
            'plantTrailer' => 'Plant Trailer',
            'primeMover' => 'Prime Mover',
            'refrigeratedTrailer' => 'Refrigerated Trailer',
            'skelTrailer' => 'Skel Trailer',
            'sUV' => 'SUV',
            'tautlinerTrailer' => 'Tautliner Trailer',
            'tipperTruck' => 'Tipper Truck',
            'trailerMountedCrane' => 'Trailer-Mounted Crane',
            'trailerMountedVacuumUnit' => 'Trailer-Mounted Vacuum Unit',
            'traybackTruck' => 'Trayback Truck',
            'truckMountedCrane' => 'Truck-Mounted Crane',
            'utility' => 'Utility',
            'vacuumTruck' => 'Vacuum Truck',
            'waterTruck' => 'Water Truck',
        ];
    }
}
