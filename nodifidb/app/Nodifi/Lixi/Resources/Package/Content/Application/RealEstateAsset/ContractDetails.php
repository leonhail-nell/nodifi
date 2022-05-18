<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContractDetails extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_Vendor;

    /** @var float|int|null */
    public $contractPriceAmount;

    /** @var float|int|null */
    public $depositAmount;

    /** @var float|int|null */
    public $depositPaid;

    /** @var float|int|null */
    public $depositPaidConstruction;

    /** @var float|int|null */
    public $depositPaidLand;

    /** @var float|int|null */
    public $depositPercentageRequested;

    /** @var float|int|null */
    public $transferOfLandAmount;

    public ?DateTimeImmutable $contractDate;

    public ?DateTimeImmutable $estimatedSettlementDate;

    public ?DateTimeImmutable $financeApprovalDate;

    public ?YesNo $armsLengthTransaction;

    public ?YesNo $earlyReleaseOfDepositAuthorityRequested;

    public ?YesNo $licencedRealEstateAgentContract;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'armsLengthTransaction' => YesNo::tryFrom(data_get($parameters, 'armsLengthTransaction')),
            'contractDate' => $this->parseDate(data_get($parameters, 'contractDate')),
            'earlyReleaseOfDepositAuthorityRequested' => YesNo::tryFrom(data_get($parameters, 'earlyReleaseOfDepositAuthorityRequested')),
            'estimatedSettlementDate' => $this->parseDate(data_get($parameters, 'estimatedSettlementDate')),
            'financeApprovalDate' => $this->parseDate(data_get($parameters, 'financeApprovalDate')),
            'licencedRealEstateAgentContract' => YesNo::tryFrom(data_get($parameters, 'licencedRealEstateAgentContract')),
        ]));
    }
}
