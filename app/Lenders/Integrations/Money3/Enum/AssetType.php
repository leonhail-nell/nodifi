<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Kinds\Asset as NodifiAsset;
use Spatie\Enum\Enum as BaseEnum;

/**
 * @method static self boat()
 * @method static self businessOwnedMarketValue()
 * @method static self caravan()
 * @method static self cash()
 * @method static self chequeSavingAccount()
 * @method static self companyShares()
 * @method static self depositPaid()
 * @method static self downPaymentCash()
 * @method static self downPaymentEqualization()
 * @method static self downPaymentGift()
 * @method static self downPaymentGrant()
 * @method static self downPaymentInheritanceInsurance()
 * @method static self downPaymentInvestment()
 * @method static self downPaymentLottery()
 * @method static self downPaymentRentToOwnEquity()
 * @method static self downPaymentSale()
 * @method static self downPaymentSaleAsset()
 * @method static self downPaymentSweatEquity()
 * @method static self furniturePersonalEffects()
 * @method static self giftedAmount()
 * @method static self houseLand()
 * @method static self householdGoods()
 * @method static self insuredValueOfHome()
 * @method static self lifeInsuranceSurrenderValue()
 * @method static self motorVehicle()
 * @method static self motorcycle()
 * @method static self netWorth()
 * @method static self other()
 * @method static self otherBankAccount()
 * @method static self otherInsurance()
 * @method static self shares()
 * @method static self superannuation()
 * @method static self superannuationCurrentFaceValue()
 * @method static bool isBoat(int|string $value = null)
 * @method static bool isBusinessOwnedMarketValue(int|string $value = null)
 * @method static bool isCaravan(int|string $value = null)
 * @method static bool isCash(int|string $value = null)
 * @method static bool isChequeSavingAccount(int|string $value = null)
 * @method static bool isCompanyShares(int|string $value = null)
 * @method static bool isDepositPaid(int|string $value = null)
 * @method static bool isDownPaymentCash(int|string $value = null)
 * @method static bool isDownPaymentEqualization(int|string $value = null)
 * @method static bool isDownPaymentGift(int|string $value = null)
 * @method static bool isDownPaymentGrant(int|string $value = null)
 * @method static bool isDownPaymentInheritanceInsurance(int|string $value = null)
 * @method static bool isDownPaymentInvestment(int|string $value = null)
 * @method static bool isDownPaymentLottery(int|string $value = null)
 * @method static bool isDownPaymentRentToOwnEquity(int|string $value = null)
 * @method static bool isDownPaymentSale(int|string $value = null)
 * @method static bool isDownPaymentSaleAsset(int|string $value = null)
 * @method static bool isDownPaymentSweatEquity(int|string $value = null)
 * @method static bool isFurniturepersonalEffects(int|string $value = null)
 * @method static bool isGiftedAmount(int|string $value = null)
 * @method static bool isHouseLand(int|string $value = null)
 * @method static bool isHouseholdGoods(int|string $value = null)
 * @method static bool isInsuredValueOfHome(int|string $value = null)
 * @method static bool isLifeInsuranceSurrenderValue(int|string $value = null)
 * @method static bool isMotorVehicle(int|string $value = null)
 * @method static bool isMotorcycle(int|string $value = null)
 * @method static bool isNetWorth(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isOtherBankAccount(int|string $value = null)
 * @method static bool isOtherInsurance(int|string $value = null)
 * @method static bool isShares(int|string $value = null)
 * @method static bool isSuperannuation(int|string $value = null)
 * @method static bool isSuperannuationCurrentFaceValue(int|string $value = null)
 */
class AssetType extends BaseEnum implements Nodifiable
{
    use MapsToLender;

    public static function lenderDefault(): ?BaseEnum
    {
        return static::other();
    }

    public static function map(): array
    {
        return [
            NodifiAsset::businessAccount()->value => static::cash()->value,
            NodifiAsset::personalAccount()->value => static::cash()->value,
            NodifiAsset::termDeposit()->value => static::cash()->value,
            NodifiAsset::homeContents()->value => static::householdGoods()->value,
            NodifiAsset::businessEquity()->value => static::businessOwnedMarketValue()->value,
            NodifiAsset::goodwillOfBusiness()->value => static::businessOwnedMarketValue()->value,
            NodifiAsset::managedFunds()->value => static::otherInsurance()->value,
            NodifiAsset::shares()->value => static::shares()->value,
            NodifiAsset::superannuation()->value => static::superannuation()->value,
            NodifiAsset::superannuation()->value => static::superannuationCurrentFaceValue()->value,
            NodifiAsset::investmentProperty()->value => static::houseLand()->value,
            NodifiAsset::ownerOccupied()->value => static::houseLand()->value,
            NodifiAsset::equipment()->value => static::other()->value,
            NodifiAsset::industrialPlantLathesEtc()->value => static::other()->value,
            NodifiAsset::materialHandlingForkLiftsEtc()->value => static::other()->value,
            NodifiAsset::medicalEquipment()->value => static::other()->value,
            NodifiAsset::officeEquipmentCopiersEtc()->value => static::other()->value,
            NodifiAsset::computerHardware()->value => static::other()->value,
            NodifiAsset::POSSystems()->value => static::other()->value,
            NodifiAsset::solarEquipment()->value => static::other()->value,
            NodifiAsset::otherNotListed()->value => static::other()->value,
            NodifiAsset::machinery()->value => static::other()->value,
            NodifiAsset::agriculturalMachinery()->value => static::other()->value,
            NodifiAsset::yellowGoods()->value => static::other()->value,
            NodifiAsset::stock()->value => static::other()->value,
            NodifiAsset::toolsOfTrade()->value => static::other()->value,
            NodifiAsset::motorVehicle()->value => static::motorVehicle()->value,
            NodifiAsset::boat()->value => static::boat()->value,
            NodifiAsset::camperTrailer()->value => static::caravan()->value,
            NodifiAsset::caravan()->value => static::caravan()->value,
            NodifiAsset::heavyVehicles()->value => static::motorVehicle()->value,
            NodifiAsset::primeMover()->value => static::motorVehicle()->value,
            NodifiAsset::rigidTruck45t()->value => static::motorVehicle()->value,
            NodifiAsset::trailerTruck()->value => static::motorVehicle()->value,
            NodifiAsset::bus()->value => static::motorVehicle()->value,
            NodifiAsset::crane()->value => static::motorVehicle()->value,
            NodifiAsset::motorBike()->value => static::motorcycle()->value,
            NodifiAsset::otherVehicle()->value => static::motorVehicle()->value,
            NodifiAsset::jetski()->value => static::boat()->value,
            NodifiAsset::motorHome()->value => static::motorVehicle()->value,
            NodifiAsset::lightTrailer()->value => static::other()->value,
            NodifiAsset::horseFloat()->value => static::other()->value,
        ];
    }

    protected static function values(): array
    {
        return [
            'boat' => 'Boat',
            'businessOwnedMarketValue' => 'Business Owned - Market Value',
            'caravan' => 'Caravan',
            'cash' => 'Cash',
            'chequeSavingAccount' => 'Cheque/Saving Account',
            'companyShares' => 'Company Shares',
            'depositPaid' => 'Deposit Paid',
            'downPaymentCash' => 'Down payment\Cash',
            'downPaymentEqualization' => 'Down payment\Equalization',
            'downPaymentGift' => 'Down payment\Gift',
            'downPaymentGrant' => 'Down payment\Grant',
            'downPaymentInheritanceInsurance' => 'Down payment\Inheritance - Insurance',
            'downPaymentInvestment' => 'Down payment\Investment',
            'downPaymentLottery' => 'Down payment\Lottery',
            'downPaymentRentToOwnEquity' => 'Down payment\Rent to own equity',
            'downPaymentSale' => 'Down payment\Sale',
            'downPaymentSaleAsset' => 'Down payment\Sale Asset',
            'downPaymentSweatEquity' => 'Down payment\Sweat Equity',
            'furniturePersonalEffects' => 'Furniture/Personal Effects',
            'giftedAmount' => 'Gifted Amount',
            'houseLand' => 'House & Land',
            'householdGoods' => 'Household goods',
            'insuredValueOfHome' => 'Insured value of Home',
            'lifeInsuranceSurrenderValue' => 'Life Insurance - Surrender Value',
            'motorVehicle' => 'Motor Vehicle',
            'motorcycle' => 'Motorcycle',
            'netWorth' => 'Net Worth',
            'other' => 'Other',
            'otherBankAccount' => 'Other Bank Account',
            'otherInsurance' => 'Other Insurance',
            'shares' => 'Shares',
            'superannuation' => 'Superannuation',
            'superannuationCurrentFaceValue' => 'Superannuation (Current Face Value)',
        ];
    }

    public function nodifiEnum(): string
    {
        return NodifiAsset::class;
    }
}
