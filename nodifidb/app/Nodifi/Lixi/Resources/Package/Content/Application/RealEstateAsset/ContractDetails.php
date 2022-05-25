<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\YesNo;
use DateTimeImmutable;
use Carbon\CarbonImmutable;

class ContractDetails extends LixiDataTransferObject
{
    use ParsesDates;

    public ?YesNo $armsLengthTransaction;

    public ?CarbonImmutable $contractDate;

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

    public ?YesNo $earlyReleaseOfDepositAuthorityRequested;

    public ?CarbonImmutable $estimatedSettlementDate;

    public ?CarbonImmutable $financeApprovalDate;

    public ?YesNo $licencedRealEstateAgentContract;

    /** @var float|int|null */
    public $transferOfLandAmount;

    public ?string $x_Vendor;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'armsLengthTransaction' => YesNo::tryFrom(data_get($parameters, 'armsLengthTransaction')),
            'contractDate' => $this->parseDate(data_get($parameters, 'contractDate')),
            'earlyReleaseOfDepositAuthorityRequested' => YesNo::tryFrom(data_get($parameters, 'earlyReleaseOfDepositAuthorityRequested')),
            'estimatedSettlementDate' => $this->parseDate(data_get($parameters, 'estimatedSettlementDate')),
            'financeApprovalDate' => $this->parseDate(data_get($parameters, 'financeApprovalDate')),
            'licencedRealEstateAgentContract' => YesNo::tryFrom(data_get($parameters, 'licencedRealEstateAgentContract')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Vendor',
        ];
    }
}
