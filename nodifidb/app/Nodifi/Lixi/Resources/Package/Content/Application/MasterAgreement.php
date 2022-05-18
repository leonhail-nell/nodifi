<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\MasterAgreementStatus;
use App\Nodifi\Lixi\Enum\MasterAgreementType;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MasterAgreement extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $approvedLimit;

    /** @var float|int|null */
    public $masterFacilityLimit;

    public ?DateTimeImmutable $dateOfExecution;

    public ?DateTimeImmutable $endDate;

    public ?MasterAgreementStatus $status;

    public ?MasterAgreementType $type;

    public ?PercentOwned $percentOwned;

    public ?string $description;

    public ?string $lenderAgreementNumber;

    public ?string $productCode;

    public ?string $productName;

    public ?string $purpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement\AccountToIncorporate[]|null */
    public ?array $accountToIncorporate;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement\Security[]|null */
    public ?array $security;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'dateOfExecution' => $this->parseDate(data_get($parameters, 'dateOfExecution')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'status' => MasterAgreementStatus::tryFrom(data_get($parameters, 'status')),
            'type' => MasterAgreementType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
