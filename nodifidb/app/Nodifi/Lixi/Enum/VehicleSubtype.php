<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;
use Illuminate\Support\Arr;

/**
 * @method static self beaverTailTruck()
 * @method static self cabChassisTruck()
 * @method static self cableTrailer()
 * @method static self dogTrailer()
 * @method static self flatTopTrailer()
 * @method static self lightTruckUnder4AndAHalfTonsGVM()
 * @method static self lowLoaderTrailer()
 * @method static self passenger()
 * @method static self plantTrailer()
 * @method static self primeMover()
 * @method static self refrigeratedTrailer()
 * @method static self SUV()
 * @method static self skelTrailer()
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
 * @method static bool isBeaverTailTruck(int|string $value = null)
 * @method static bool isCabChassisTruck(int|string $value = null)
 * @method static bool isCableTrailer(int|string $value = null)
 * @method static bool isDogTrailer(int|string $value = null)
 * @method static bool isFlatTopTrailer(int|string $value = null)
 * @method static bool isLightTruckUnder4AndAHalfTonsGVM(int|string $value = null)
 * @method static bool isLowLoaderTrailer(int|string $value = null)
 * @method static bool isPassenger(int|string $value = null)
 * @method static bool isPlantTrailer(int|string $value = null)
 * @method static bool isPrimeMover(int|string $value = null)
 * @method static bool isRefrigeratedTrailer(int|string $value = null)
 * @method static bool isSUV(int|string $value = null)
 * @method static bool isSkelTrailer(int|string $value = null)
 * @method static bool isTautlinerTrailer(int|string $value = null)
 * @method static bool isTipperTruck(int|string $value = null)
 * @method static bool isTrailerMountedCrane(int|string $value = null)
 * @method static bool isTrailerMountedVacuumUnit(int|string $value = null)
 * @method static bool isTraybackTruck(int|string $value = null)
 * @method static bool isTruckMountedCrane(int|string $value = null)
 * @method static bool isUtility(int|string $value = null)
 * @method static bool isVacuumTruck(int|string $value = null)
 * @method static bool isWaterTruck(int|string $value = null)
 */
class VehicleSubtype extends Enum
{
    protected static function values(): array
    {
        return [
            'beaverTailTruck' => 'Beaver Tail Truck',
            'cabChassisTruck' => 'Cab Chassis Truck',
            'cableTrailer' => 'Cable Trailer',
            'dogTrailer' => 'Dog Trailer',
            'flatTopTrailer' => 'Flat Top Trailer',
            'lightTruckUnder4AndAHalfTonsGVM' => 'Light Truck Under 4 and a Half Tons GVM',
            'lowLoaderTrailer' => 'Low Loader Trailer',
            'passenger' => 'Passenger',
            'plantTrailer' => 'Plant Trailer',
            'primeMover' => 'Prime Mover',
            'refrigeratedTrailer' => 'Refrigerated Trailer',
            'skelTrailer' => 'Skel Trailer',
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
