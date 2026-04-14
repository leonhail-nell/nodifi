<?php

declare(strict_types=1);

namespace App\DataImport\Enums;

use App\Nodifi\Enum\Kinds\Purchase;

final class PurchaseType
{
    private const array MAP = [
        'motor vehicle' => 'motorVehicle',
        'motorbike (road registered)' => 'motorbikeRoadRegistered',
        'motorhome' => 'motorhome',
        'caravan' => 'caravan',
        'camper trailer' => 'camperTrailer',
        'boat (moored)' => 'boatMoared',
        'boat (trailered)' => 'boatTrailered',
        'jetski' => 'jetski',
        'marine engine' => 'marineEngine',
        'heavy vehicles' => 'heavyVehicles',
        'prime mover' => 'primeMover',
        'rigid truck (4.5t)' => 'rigidTruck45t',
        'trailer truck' => 'trailerTruck',
        'bus' => 'bus',
        'crane' => 'crane',
        'agricultural machinery' => 'agriculturalMachinery',
        'yellow goods' => 'yellowGoods',
        'industrial plant' => 'industrialPlantLathesEtc',
        'material handling (forklifts etc)' => 'materialHandlingForkLiftsEtc',
        'medical equipment' => 'medicalEquipment',
        'office equipment (copiers etc)' => 'officeEquipmentCopiersEtc',
        'computer hardware' => 'computerHardware',
        'pos systems' => 'POSSystems',
        'solar equipment' => 'solarEquipment',
        'leisure goods' => 'leisureGoods',
        'light trailer' => 'lightTrailer',
        'horse float' => 'horseFloat',
        'trail bike (unregistered)' => 'trailBikeUnregistered',
        'other equipment' => 'otherEquipment',
        'other (not listed)' => 'otherNotListed',
    ];

    public static function toKind(?string $value): ?Purchase
    {
        if (blank($value)) {
            return null;
        }

        $key = self::MAP[strtolower(trim($value))] ?? null;

        if (is_null($key)) {
            return null;
        }

        return Purchase::$key();
    }
}
