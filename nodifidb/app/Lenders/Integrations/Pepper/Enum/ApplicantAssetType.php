<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\Enum;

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
 */
class ApplicantAssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiAsset::POSSystems()->label => static::other()->value,
            NodifiAsset::agriculturalMachinery()->label => static::other()->value,
            NodifiAsset::boat()->label => static::boatWatercraft()->value,
            NodifiAsset::bus()->label => static::motorVehicle()->value,
            NodifiAsset::businessAccount()->label => static::savings()->value,
            NodifiAsset::businessEquity()->label => static::other()->value,
            NodifiAsset::camperTrailer()->label => static::caravan()->value,
            NodifiAsset::caravan()->label => static::caravan()->value,
            NodifiAsset::computerHardware()->label => static::other()->value,
            NodifiAsset::crane()->label => static::motorVehicle()->value,
            NodifiAsset::equipment()->label => static::other()->value,
            NodifiAsset::goodwillOfBusiness()->label => static::other()->value,
            NodifiAsset::homeContents()->label => static::homeContents()->value,
            NodifiAsset::horseFloat()->label => static::other()->value,
            NodifiAsset::industrialPlantLathesEtc()->label => static::other()->value,
            NodifiAsset::investmentProperty()->label => static::investmentProperty()->value,
            NodifiAsset::jetski()->label => static::boatWatercraft()->value,
            NodifiAsset::lightTrailer()->label => static::other()->value,
            NodifiAsset::managedFunds()->label => static::other()->value,
            NodifiAsset::materialHandlingForkLiftsEtc()->label => static::other()->value,
            NodifiAsset::medicalEquipment()->label => static::other()->value,
            NodifiAsset::motorBike()->label => static::motorBike()->value,
            NodifiAsset::motorHome()->label => static::caravan()->value,
            NodifiAsset::motorVehicle()->label => static::motorVehicle()->value,
            NodifiAsset::officeEquipmentCopiersEtc()->label => static::other()->value,
            NodifiAsset::otherNotListed()->label => static::other()->value,
            NodifiAsset::otherVehicle()->label => static::other()->value,
            NodifiAsset::ownerOccupied()->label => static::residentialProperty()->value,
            NodifiAsset::personalAccount()->label => static::savings()->value,
            NodifiAsset::primeMover()->label => static::motorVehicle()->value,
            NodifiAsset::rigidTruck45t()->label => static::motorVehicle()->value,
            NodifiAsset::shares()->label => static::shares()->value,
            NodifiAsset::solarEquipment()->label => static::other()->value,
            NodifiAsset::stock()->label => static::toolsTradeEquipment()->value,
            NodifiAsset::superannuation()->label => static::superannuation()->value,
            NodifiAsset::termDeposit()->label => static::termDeposit()->value,
            NodifiAsset::toolsOfTrade()->label => static::toolsTradeEquipment()->value,
            NodifiAsset::trailerTruck()->label => static::motorVehicle()->value,
            NodifiAsset::yellowGoods()->label => static::other()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiAsset::class;
    }

    public static function lenderDefault(): ?BaseEnum
    {
        return static::other();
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
        ];
    }
}
