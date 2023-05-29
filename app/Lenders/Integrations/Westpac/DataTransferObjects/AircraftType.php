<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\Enum;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;

final class AircraftType extends DataTransferObject
{
    public string $UniqueID;

    public ?int $airFrameHours;

    public ?Money $amountFinanced;

    public ?string $assetCondition;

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

    public ?int $engineHoursTotal;

    public ?int $engineHoursTTR;

    public ?string $engineNumber;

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

    public ?string $registration;

    public ?CarbonInterface $registrationExpiryDate;

    public ?Money $residualPayment;

    public ?Money $residualPaymentInclGST;

    public ?float $residualPaymentPercent;

    public ?string $RVNotes;

    public ?string $serialNumber;

    public ?string $servicingHistory;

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

    public ?Money $value;

    public ?int $year;

    public function attributes(): array
    {
        return [
            'UniqueID',
        ];
    }
}
