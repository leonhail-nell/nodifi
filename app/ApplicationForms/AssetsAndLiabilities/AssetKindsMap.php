<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities;

use App\Nodifi\Enum\Kinds;

class AssetKindsMap
{
    public static function vehicles(): array
    {
        return [
            Kinds\Asset::vehicleMotor(),
            Kinds\Asset::motorVehicle(),
            Kinds\Asset::vehicleOther(),
            Kinds\Asset::boat(),
            Kinds\Asset::camperTrailer(),
            Kinds\Asset::caravan(),
            Kinds\Asset::heavyVehicles(),
            Kinds\Asset::primeMover(),
            Kinds\Asset::rigidTruck45t(),
            Kinds\Asset::trailerTruck(),
            Kinds\Asset::bus(),
            Kinds\Asset::crane(),
            Kinds\Asset::motorBike(),
            Kinds\Asset::otherVehicle(),
            Kinds\Asset::jetski(),
            Kinds\Asset::motorHome(),
            Kinds\Asset::lightTrailer(),
            Kinds\Asset::horseFloat(),
        ];
    }

    public static function property(): array
    {
        return [
            Kinds\Asset::propertyInvestment(),
            Kinds\Asset::investmentProperty(),
            Kinds\Asset::propertyOwnerOccupied(),
            Kinds\Asset::ownerOccupied(),
        ];
    }

    public static function cashInBank(): array
    {
        return [
            Kinds\Asset::cashInBank(),
            Kinds\Asset::businessAccount(),
            Kinds\Asset::personalAccount(),
            Kinds\Asset::termDeposit(),
        ];
    }

    public static function otherInvestmentsStockAndEquipment(): array
    {
        return [
            Kinds\Asset::otherInvestment(),
            Kinds\Asset::businessEquity(),
            Kinds\Asset::goodwillOfBusiness(),
            Kinds\Asset::managedFunds(),
            Kinds\Asset::shares(),
            Kinds\Asset::superannuation(),
            Kinds\Asset::stockEquipment(),
            Kinds\Asset::equipment(),
            Kinds\Asset::industrialPlantLathesEtc(),
            Kinds\Asset::materialHandlingForkLiftsEtc(),
            Kinds\Asset::medicalEquipment(),
            Kinds\Asset::officeEquipmentCopiersEtc(),
            Kinds\Asset::computerHardware(),
            Kinds\Asset::POSSystems(),
            Kinds\Asset::solarEquipment(),
            Kinds\Asset::otherNotListed(),
            Kinds\Asset::machinery(),
            Kinds\Asset::agriculturalMachinery(),
            Kinds\Asset::stock(),
            Kinds\Asset::toolsOfTrade(),
            Kinds\Asset::yellowGoods(),
        ];
    }

    public static function homeContents(): array
    {
        return [
            Kinds\Asset::homeContents(),
        ];
    }

    public static function motorVehicleExpenses(): array
    {
        return [
            Kinds\Asset::vehicleMotor(),
            Kinds\Asset::motorVehicle(),
        ];
    }

    public static function otherVehicleExpenses(): array
    {
        return [
            Kinds\Asset::vehicleOther(),
            Kinds\Asset::boat(),
            Kinds\Asset::camperTrailer(),
            Kinds\Asset::caravan(),
            Kinds\Asset::heavyVehicles(),
            Kinds\Asset::primeMover(),
            Kinds\Asset::rigidTruck45t(),
            Kinds\Asset::trailerTruck(),
            Kinds\Asset::bus(),
            Kinds\Asset::crane(),
            Kinds\Asset::motorBike(),
            Kinds\Asset::otherVehicle(),
            Kinds\Asset::jetski(),
            Kinds\Asset::motorHome(),
            Kinds\Asset::lightTrailer(),
            Kinds\Asset::horseFloat(),
        ];
    }

    public static function ownerOccupiedExpenses(): array
    {
        return [
            Kinds\Asset::propertyOwnerOccupied(),
            Kinds\Asset::ownerOccupied(),
        ];
    }

    public static function investmentPropertyExpenses(): array
    {
        return [
            Kinds\Asset::propertyInvestment(),
            Kinds\Asset::investmentProperty(),
        ];
    }
}
