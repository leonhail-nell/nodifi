<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Asset as NodifiAsset;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self homeProperty()
 * @method static self investmentProperty()
 * @method static self cash()
 * @method static self sharesTrustsFunds()
 * @method static self motorVehicle()
 * @method static self plantAndEquipment()
 * @method static self superannuation()
 * @method static self recreationalAsset()
 * @method static self homeContents()
 * @method static bool isHomeProperty(int|string $value = null)
 * @method static bool isInvestmentProperty(int|string $value = null)
 * @method static bool isCash(int|string $value = null)
 * @method static bool isSharesTrustsFunds(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isPlantAndEquipment(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isRecreationalAsset(int|string $value = null)
 * @method static bool isHomeContents(int|string $value = null)
 */
class FinancialAssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            NodifiAsset::propertyOwnerOccupied()->value => static::homeProperty()->value,
            NodifiAsset::propertyInvestment()->value => static::investmentProperty()->value,
            NodifiAsset::cashInBank()->value => static::cash()->value,
            NodifiAsset::vehicleMotor()->value => static::motorVehicle()->value,
            NodifiAsset::stockEquipment()->value => static::plantAndEquipment()->value,
            NodifiAsset::homeContents()->value => static::homeContents()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiAsset::class;
    }

    protected static function values(): array
    {
        return [
            'homeProperty' => 'HOME_PROPERTY',
            'investmentProperty' => 'INVESTMENT_PROPERTY',
            'cash' => 'CASH',
            'sharesTrustsFunds' => 'SHARES_TRUSTS_FUNDS',
            'motorVehicle' => 'MOTOR_VEHICLE',
            'plantAndEquipment' => 'PLANT_AND_EQUIPMENT',
            'superannuation' => 'SUPPERANNUATION',
            'recreationalAsset' => 'RECREATIONAL_ASSET',
            'homeContents' => 'HOME_CONTENTS',
        ];
    }
}
