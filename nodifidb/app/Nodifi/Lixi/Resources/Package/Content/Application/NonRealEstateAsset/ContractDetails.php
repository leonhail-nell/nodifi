<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\SupplierType;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContractDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Vendor;

    public ?DateTimeImmutable $contractDate;

    public ?DateTimeImmutable $estimatedSettlementDate;

    public ?SupplierType $supplierType;

    public ?YesNo $GSTInclusive;

    public ?YesNo $GSTOverwritten;

    public ?float $GSTAmount;

    public ?float $contractPriceAmount;

    public ?float $depositAmount;

    public ?float $depositPaid;

    public ?float $inputTaxCredit;

    public ?float $insurancePremium;

    public ?float $luxuryCarTax;

    public ?float $netTradeIn;

    public ?float $nonClaimableGST;

    public ?float $onRoadCosts;

    public ?float $otherCost;

    public ?float $registrationCost;

    public ?float $stampDuty;

    public ?float $totalCost;

    public ?float $tradeInAmount;

    public ?float $tradeInExistingFinance;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'GSTInclusive' => YesNo::tryFrom(data_get($parameters, 'GSTInclusive')),
            'GSTOverwritten' => YesNo::tryFrom(data_get($parameters, 'GSTOverwritten')),
            'contractDate' => $this->parseDate(data_get($parameters, 'contractDate')),
            'estimatedSettlementDate' => $this->parseDate(data_get($parameters, 'estimatedSettlementDate')),
            'supplierType' => SupplierType::tryFrom(data_get($parameters, 'supplierType')),
        ]));
    }
}
