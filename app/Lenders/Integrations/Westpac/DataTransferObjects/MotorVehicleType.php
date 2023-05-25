<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class MotorVehicleType extends DataTransferObject
{
    public string $UniqueID;

    public ?Money $amountFinanced;

    public ?string $assetDesc;

    public ?float $autoRV;

    public ?string $badge;

    public ?Enum\YesNo $balloonInputPattern;

    public ?string $body;

    public ?string $buyBack;

    public ?Money $buyBackAmount;

    public ?Enum\BuyBackParty $buyBackParty;

    public ?string $buyBackPartyName;

    public ?Enum\YesNo $collateralType;

    public ?string $colour;

    public ?Enum\Condition $condition;

    public ?Enum\Cylinders $cylinders;

    public ?Money $deposit;

    public ?string $documentationDescription;

    public ?Enum\Doors $doors;

    public ?string $engineCapacity;

    public ?string $engineNumber;

    public ?Enum\FinancedGoodType $financedGoodType;

    public ?Enum\FuelType $fuelType;

    public ?int $GGResult;

    public ?AddressType $goodToBeUsedAddress;

    public ?Money $GST;

    public ?Enum\YesNo $GSTInclusive;

    public ?Enum\YesNo $GSTOverwritten;

    public ?Money $inputTaxCredit;

    public ?Money $insurance;

    public ?Enum\YesNo $isBuyBack;

    public ?Enum\YesNo $isManualRVFromBrokerOrBanker;

    public ?int $kilometres;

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

    public ?string $options;

    public ?Money $otherCost;

    public ?string $otherInformation;

    public ?OwnershipType $ownership;

    public ?Enum\YesNo $PMSI;

    public ?Enum\YesNo $PPSR1;

    public ?Enum\YesNo $PPSR2;

    public ?Enum\YesNo $PPSR3;

    public ?string $PPSR4;

    public ?Enum\YesNo $PPSR5;

    public ?string $PPSR6;

    public ?Enum\YesNo $PPSR7;

    public ?string $PPSR8;

    public ?Money $priceExcludeGst;

    public ?Money $priceIncludeGst;

    public ?int $quantity;

    public ?Money $registerationCost;

    public ?string $registration;

    public ?CarbonInterface $registrationExpiryDate;

    public ?Money $residualPayment;

    public ?Money $residualPaymentInclGST;

    public ?float $residualPaymentPercent;

    public ?string $retail;

    public ?string $RRP;

    public ?string $RVNotes;

    public ?string $serialNumber;

    public ?string $series;

    public ?Money $stampDuty;

    public ?Enum\Agricultural\SubFinancedGoodType $subFinancedGoodType;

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

    public ?Enum\Transmission $transmission;

    public ?Money $value;

    public ?string $variant;

    public ?int $year;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
