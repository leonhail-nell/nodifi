<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\NullNodifiable;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

abstract class FinancedGoodType extends DataTransferObject
{
    public ?Money $amountFinanced;

    public ?string $assetDesc;

    public ?float $autoRV;

    public ?YesNo $balloonInputPattern;

    public ?string $buyBack;

    public ?Money $buyBackAmount;

    public ?Enum\BuyBackParty $buyBackParty;

    public ?string $buyBackPartyName;

    public ?YesNo $collateralType;

    public ?Enum\Condition $condition;

    public ?Money $deposit;

    public ?string $documentationDescription;

    public ?Enum\FinancedGoodType $financedGoodType;

    public ?int $GGResult;

    public ?AddressType $goodToBeUsedAddress;

    public ?Money $GST;

    public ?YesNo $GSTInclusive;

    public ?YesNo $GSTOverwritten;

    public ?Money $inputTaxCredit;

    public ?Money $insurance;

    public ?YesNo $isBuyBack;

    public ?YesNo $isManualRVFromBrokerOrBanker;

    public ?Money $luxuryCarTax;

    public ?string $make;

    public ?string $makeDropDown;

    public ?string $makeOther;

    public ?Money $manualRV;

    public ?Money $minimumResidualValue;

    public ?string $model;

    public ?Money $netTradeIn;

    public ?Money $nonClaimableGST;

    public ?string $NVIC;

    public ?Money $onRoadCosts;

    public ?Money $otherCost;

    public ?string $otherInformation;

    public ?OwnershipType $ownership;

    public ?YesNo $PMSI;

    public ?YesNo $PPSR1;

    public ?YesNo $PPSR2;

    public ?YesNo $PPSR3;

    public ?string $PPSR4;

    public ?YesNo $PPSR5;

    public ?string $PPSR6;

    public ?YesNo $PPSR7;

    public ?string $PPSR8;

    public ?Money $priceExcludeGst;

    public ?Money $priceIncludeGst;

    public ?int $quantity;

    public ?Money $registerationCost;

    public ?Money $residualPayment;

    public ?Money $residualPaymentInclGST;

    public ?float $residualPaymentPercent;

    public ?string $RVNotes;

    public ?string $serialNumber;

    public ?Money $stampDuty;

    public ?AddressType $supplierAddress;

    public ?string $supplierName;

    public ?Enum\SupplierType $supplierType;

    public ?float $taxDepreciationRate;

    public ?TaxInvoiceInformationType $taxInvoiceInformation;

    public ?string $thirdPartyABNACN;

    public ?AddressType $thirdPartyAddress;

    public ?Money $totalCost;

    public ?Money $tradeIn;

    public ?Money $tradeInExistingFinance;

    public ?Money $value;

    public ?int $year;

    public function __construct(array $parameters = [])
    {
        // Remove the `kind_id` from the `$parameters` array, which will otherwise fail to map
        $kind = Arr::pull($parameters, 'kind_id');

        parent::__construct(array_merge($parameters, [
            'financedGoodType' => $parameters['financedGoodType'] ?? Enum\FinancedGoodType::fromNodifi($kind),
            // If we have been provided the `subFinancedGoodType` i.e. from lender-specific mapping, use it,
            // otherwise, we want to map the relevant enum based on the FinancedGoodType object we're in.
            'subFinancedGoodType' => $parameters['subFinancedGoodType'] ?? call_user_func([match (static::class) {
                AgriculturalType::class => Enum\Agricultural\SubFinancedGoodType::class,
                CleaningFinancedGoodType::class => Enum\CleaningFinancedGood\SubFinancedGoodType::class,
                EarthMovingFinancedGoodType::class => Enum\EarthMovingFinancedGood\SubFinancedGoodType::class,
                FinancialAssetFinancedGoodType::class => Enum\FinancialAssetFinancedGood\SubFinancedGoodType::class,
                GeneralPlantEquipmentType::class => Enum\GeneralPlantEquipment\SubFinancedGoodType::class,
                HospitalityFinancedGoodType::class => Enum\HospitalityFinancedGood\SubFinancedGoodType::class,
                ITandAVFinancedGoodType::class => Enum\ITandAVFinancedGood\SubFinancedGoodType::class,
                MaterialHandlingFinancedGoodType::class => Enum\MaterialHandlingFinancedGood\SubFinancedGoodType::class,
                MedicalFinancedGoodType::class => Enum\MedicalFinancedGood\SubFinancedGoodType::class,
                MobileComputingFinancedGoodType::class => Enum\MobileComputingFinancedGood\SubFinancedGoodType::class,
                MotorVehicleType::class => Enum\MotorVehicleCarExistLoan\SubFinancedGoodType::class,
                OfficeEquipmentFinancedGoodType::class => Enum\OfficeEquipmentFinancedGood\SubFinancedGoodType::class,
                OtherFinancedGoodType::class => Enum\OtherFinancedGood\SubFinancedGoodType::class,
                ToolsOfTradeFinancedGoodType::class => Enum\ToolsOfTradeFinancedGood\SubFinancedGoodType::class,
                default => NullNodifiable::class,
            }, 'fromNodifi'], $kind),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): static
    {
        return new static([
            'kind_id' => $purchase->kind_id,
            'UniqueID' => ModelStore::remember($purchase),
            'assetDesc' => $purchase->description,
            'condition' => Enum\Condition::fromNodifi($purchase->condition),
            'deposit' => Money::make($purchase->cash_deposit),
            'financedGoodType' => $purchase->lender->westpac->financedGoodType,
            'make' => $purchase->make,
            'model' => $purchase->model,
            'ownership' => OwnershipType::fromPurchase($purchase),
            'quantity' => 1, // always one, seeing as we have multiple purchase resources
            'serialNumber' => $purchase->serial_number,
            'subFinancedGoodType' => $purchase->lender->westpac->subFinancedGoodType,
            'supplierType' => Enum\SupplierType::fromNodifi($purchase->application->loan->sale_type),
            'tradeIn' => Money::make($purchase->trade_in_amount),
            'value' => $value = Money::make($purchase->purchase_price),
            'GST' => $value->dividedBy(11),
        ]);
    }

    public function toArray(): array
    {
        return array_filter(array_of_strings(parent::toArray(), except: [
            'BuyBackParty',
            'GoodToBeUsedAddress',
            'Ownership',
            'SupplierAddress',
            'TaxInvoiceInformation',
            'ThirdPartyAddress',
        ]), fn ($value) => filled($value));
    }
}
