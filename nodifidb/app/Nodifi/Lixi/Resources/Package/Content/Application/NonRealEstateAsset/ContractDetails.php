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

    /** @var float|int|null */
    public $GSTAmount;

    /** @var float|int|null */
    public $contractPriceAmount;

    /** @var float|int|null */
    public $depositAmount;

    /** @var float|int|null */
    public $depositPaid;

    /** @var float|int|null */
    public $inputTaxCredit;

    /** @var float|int|null */
    public $insurancePremium;

    /** @var float|int|null */
    public $luxuryCarTax;

    /** @var float|int|null */
    public $netTradeIn;

    /** @var float|int|null */
    public $nonClaimableGST;

    /** @var float|int|null */
    public $onRoadCosts;

    /** @var float|int|null */
    public $otherCost;

    /** @var float|int|null */
    public $registrationCost;

    /** @var float|int|null */
    public $stampDuty;

    /** @var float|int|null */
    public $totalCost;

    /** @var float|int|null */
    public $tradeInAmount;

    /** @var float|int|null */
    public $tradeInExistingFinance;

    public ?DateTimeImmutable $contractDate;

    public ?DateTimeImmutable $estimatedSettlementDate;

    public ?SupplierType $supplierType;

    public ?YesNo $GSTInclusive;

    public ?YesNo $GSTOverwritten;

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
