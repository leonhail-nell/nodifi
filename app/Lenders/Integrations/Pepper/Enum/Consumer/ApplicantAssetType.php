<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum\Consumer;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Asset as NodifiAsset;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self boatWatercraft()
 * @method static self caravan()
 * @method static self homeContents()
 * @method static self investmentProperty()
 * @method static self motorBike()
 * @method static self motorVehicle()
 * @method static self other()
 * @method static self residentialProperty()
 * @method static self savings()
 * @method static self shares()
 * @method static self superannuation()
 * @method static self termDeposit()
 * @method static self toolsTradeEquipment()
 * @method static self computerElectronics()
 * @method static bool isBoatWatercraft(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isHomeContents(int|string $value = null)
 * @method static bool isInvestmentProperty(int|string $value = null)
 * @method static bool isMotorBike(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isResidentialProperty(int|string $value = null)
 * @method static bool isSavings(int|string $value = null)
 * @method static bool isShares(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isTermDeposit(int|string $value = null)
 * @method static bool isToolsTradeEquipment(int|string $value = null)
 * @method static bool isComputerElectronics(int|string $value = null)
 */
class ApplicantAssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function lenderDefault(): ?BaseEnum
    {
        return static::other();
    }

    public static function map(): array
    {
        return [
            NodifiAsset::POSSystems()->value => static::computerElectronics()->value,
            NodifiAsset::agriculturalMachinery()->value => static::toolsTradeEquipment()->value,
            NodifiAsset::boat()->value => static::boatWatercraft()->value,
            NodifiAsset::bus()->value => static::motorVehicle()->value,
            NodifiAsset::businessAccount()->value => static::savings()->value,
            NodifiAsset::businessEquity()->value => static::other()->value,
            NodifiAsset::camperTrailer()->value => static::caravan()->value,
            NodifiAsset::caravan()->value => static::caravan()->value,
            NodifiAsset::computerHardware()->value => static::computerElectronics()->value,
            NodifiAsset::crane()->value => static::other()->value,
            NodifiAsset::equipment()->value => static::other()->value,
            NodifiAsset::goodwillOfBusiness()->value => static::other()->value,
            NodifiAsset::homeContents()->value => static::homeContents()->value,
            NodifiAsset::horseFloat()->value => static::other()->value,
            NodifiAsset::industrialPlantLathesEtc()->value => static::toolsTradeEquipment()->value,
            NodifiAsset::investmentProperty()->value => static::investmentProperty()->value,
            NodifiAsset::propertyInvestment()->value => static::investmentProperty()->value,
            NodifiAsset::jetski()->value => static::boatWatercraft()->value,
            NodifiAsset::lightTrailer()->value => static::toolsTradeEquipment()->value,
            NodifiAsset::managedFunds()->value => static::other()->value,
            NodifiAsset::materialHandlingForkLiftsEtc()->value => static::toolsTradeEquipment()->value,
            NodifiAsset::medicalEquipment()->value => static::other()->value,
            NodifiAsset::motorBike()->value => static::motorBike()->value,
            NodifiAsset::motorHome()->value => static::caravan()->value,
            NodifiAsset::motorVehicle()->value => static::motorVehicle()->value,
            NodifiAsset::vehicleMotor()->value => static::motorVehicle()->value,
            NodifiAsset::officeEquipmentCopiersEtc()->value => static::computerElectronics()->value,
            NodifiAsset::otherNotListed()->value => static::other()->value,
            NodifiAsset::otherVehicle()->value => static::motorVehicle()->value,
            NodifiAsset::ownerOccupied()->value => static::residentialProperty()->value,
            NodifiAsset::propertyOwnerOccupied()->value => static::residentialProperty()->value,
            NodifiAsset::personalAccount()->value => static::savings()->value,
            NodifiAsset::primeMover()->value => static::motorVehicle()->value,
            NodifiAsset::rigidTruck45t()->value => static::motorVehicle()->value,
            NodifiAsset::shares()->value => static::shares()->value,
            NodifiAsset::solarEquipment()->value => static::other()->value,
            NodifiAsset::stock()->value => static::other()->value,
            NodifiAsset::superannuation()->value => static::superannuation()->value,
            NodifiAsset::termDeposit()->value => static::termDeposit()->value,
            NodifiAsset::toolsOfTrade()->value => static::toolsTradeEquipment()->value,
            NodifiAsset::trailerTruck()->value => static::other()->value,
            NodifiAsset::yellowGoods()->value => static::toolsTradeEquipment()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'boatWatercraft' => 'Boat/Watercraft',
            'caravan' => 'Caravan',
            'homeContents' => 'Home Contents',
            'investmentProperty' => 'Investment Property',
            'motorBike' => 'Motor Bike',
            'motorVehicle' => 'Motor Vehicle',
            'other' => 'Other',
            'residentialProperty' => 'Residential Property',
            'savings' => 'Savings',
            'shares' => 'Shares',
            'superannuation' => 'Superannuation',
            'termDeposit' => 'Term Deposit',
            'toolsTradeEquipment' => 'Tools/Trade Equipment',
            'computerElectronics' => 'Computer/Electronics',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiAsset::class;
    }
}
