<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition;

use App\Nodifi\Enum\Kinds;

final readonly class StatementOfPositionKindMap
{
    public static function cash(): array
    {
        return [
            Kinds\Asset::cashInBank(),
            Kinds\Asset::businessAccount(),
            Kinds\Asset::personalAccount(),
            Kinds\Asset::termDeposit(),
            Kinds\Liability::cardsCredit(),
            Kinds\Liability::creditCard(),
            Kinds\Liability::fuelCard(),
            Kinds\Liability::lineOfCreditUnsecured(),
            Kinds\Liability::overdraft(),
            Kinds\Liability::storeCard(),
        ];
    }

    public static function property(): array
    {
        return [
            Kinds\Asset::propertyOwnerOccupied(),
            Kinds\Asset::investmentProperty(),
            Kinds\Asset::propertyInvestment(),
            Kinds\Asset::ownerOccupied(),
        ];
    }

    public static function investment(): array
    {
        return [
            Kinds\Asset::managedFunds(),
            Kinds\Asset::shares(),
            Kinds\Asset::superannuation(),
        ];
    }

    public static function vehicle(): array
    {
        return [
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
            Kinds\Asset::yellowGoods(),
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

    public static function business(): array
    {
        return [
            Kinds\Asset::businessEquity(),
            Kinds\Asset::goodwillOfBusiness(),
        ];
    }

    public static function other(): array
    {
        return [
            Kinds\Asset::homeContents(),
            Kinds\Asset::stock(),
            Kinds\Asset::toolsOfTrade(),
            Kinds\Liability::loanOther(),
            Kinds\Liability::interestFreeNonCard(),
            Kinds\Liability::loanAsGuarantor(),
            Kinds\Liability::otherLoan(),
            Kinds\Liability::payDayLoan(),
            Kinds\Liability::unsecuredPersonalLoan(),
            Kinds\Liability::HECSHELP(),
            Kinds\Liability::otherLiability(),
            Kinds\Liability::outstandingTaxation(),
        ];
    }
}
