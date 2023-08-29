<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum\Asset;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;
use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Asset;

enum AssetType: string implements HasLabel, Nodifiable
{
    use Labellable;
    use MapsToLender;

    case RealEstate = 'RealEstate';

    case RealEstateInvestment = 'RealEstateInvestment';

    case Vehicle = 'Vehicle';

    case Superannuation = 'Superannuation';

    case CashInvestments = 'CashInvestments';

    case PersonalEffects = 'PersonalEffects';

    case BusinessEquity = 'BusinessEquity';

    case PlantAndEquipment = 'PlantAndEquipment';

    case Other = 'Other';

    public static function map(): array
    {
        return [
            Asset::businessAccount()->value => self::CashInvestments->value,
            Asset::personalAccount()->value => self::CashInvestments->value,
            Asset::termDeposit()->value => self::CashInvestments->value,
            Asset::businessEquity()->value => self::BusinessEquity->value,
            Asset::goodwillOfBusiness()->value => self::Other->value,
            Asset::managedFunds()->value => self::Other->value,
            Asset::shares()->value => self::Other->value,
            Asset::superannuation()->value => self::Other->value,
            Asset::investmentProperty()->value => self::RealEstateInvestment->value,
            Asset::ownerOccupied()->value => self::RealEstate->value,
            Asset::industrialPlantLathesEtc()->value => self::PlantAndEquipment->value,
            Asset::materialHandlingForkLiftsEtc()->value => self::PlantAndEquipment->value,
            Asset::medicalEquipment()->value => self::PlantAndEquipment->value,
            Asset::officeEquipmentCopiersEtc()->value => self::PlantAndEquipment->value,
            Asset::computerHardware()->value => self::PlantAndEquipment->value,
            Asset::POSSystems()->value => self::PlantAndEquipment->value,
            Asset::solarEquipment()->value => self::PlantAndEquipment->value,
            Asset::otherNotListed()->value => self::Other->value,
            Asset::agriculturalMachinery()->value => self::PlantAndEquipment->value,
            Asset::yellowGoods()->value => self::PlantAndEquipment->value,
            Asset::stock()->value => self::PlantAndEquipment->value,
            Asset::toolsOfTrade()->value => self::PlantAndEquipment->value,
            Asset::motorVehicle()->value => self::Vehicle->value,
            Asset::boat()->value => self::Vehicle->value,
            Asset::camperTrailer()->value => self::Vehicle->value,
            Asset::camperTrailer()->value => self::Vehicle->value,
            Asset::heavyVehicles()->value => self::Vehicle->value,
            Asset::primeMover()->value => self::Vehicle->value,
            Asset::rigidTruck45t()->value => self::Vehicle->value,
            Asset::trailerTruck()->value => self::Vehicle->value,
            Asset::bus()->value => self::Vehicle->value,
            Asset::crane()->value => self::Vehicle->value,
            Asset::motorBike()->value => self::Vehicle->value,
            Asset::otherVehicle()->value => self::Vehicle->value,
            Asset::jetski()->value => self::Vehicle->value,
            Asset::motorHome()->value => self::Vehicle->value,
            Asset::lightTrailer()->value => self::Vehicle->value,
            Asset::horseFloat()->value => self::Vehicle->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Asset::class;
    }

    public function label(): string
    {
        return match ($this) {
            self::RealEstate => 'Real Estate - Residential',
            self::RealEstateInvestment => 'Real Estate - Investment',
            self::Vehicle => 'Vehicle',
            self::Superannuation => 'Superannuation',
            self::CashInvestments => 'Cash / Investments',
            self::PersonalEffects => 'Personal Effects',
            self::BusinessEquity => 'Business Equity',
            self::PlantAndEquipment => 'Plant and Equipment',
            self::Other => 'Other',
            default => $this->value
        };
    }
}
