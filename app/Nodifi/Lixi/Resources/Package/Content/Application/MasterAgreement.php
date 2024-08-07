<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\MasterAgreementStatus;
use App\Nodifi\Lixi\Enum\MasterAgreementType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Types\PercentOwned;
use Carbon\CarbonInterface;

class MasterAgreement extends LixiDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement\AccountToIncorporate[]|null */
    public ?array $accountToIncorporate;

    /** @var float|int|null */
    public $approvedLimit;

    public ?CarbonInterface $dateOfExecution;

    public ?string $description;

    public ?CarbonInterface $endDate;

    public ?string $lenderAgreementNumber;

    /** @var float|int|null */
    public $masterFacilityLimit;

    public ?PercentOwned $percentOwned;

    public ?string $productCode;

    public ?string $productName;

    public ?string $purpose;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement\Security[]|null */
    public ?array $security;

    public ?MasterAgreementStatus $status;

    public ?MasterAgreementType $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'dateOfExecution' => $this->parseDate(data_get($parameters, 'dateOfExecution')),
            'endDate' => $this->parseDate(data_get($parameters, 'endDate')),
            'status' => MasterAgreementStatus::tryFrom(data_get($parameters, 'status')),
            'type' => MasterAgreementType::tryFrom(data_get($parameters, 'type')),
        ]));
    }
}
