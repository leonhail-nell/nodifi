<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ConditionOwnerApplicationInstructions;
use App\Nodifi\Lixi\Enum\ConditionStatusApplicationInstructions;
use App\Nodifi\Lixi\Enum\PreConditionToStageApplicationInstructions;
use App\Nodifi\Lixi\Enum\YesNo;
use Carbon\CarbonInterface;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Condition extends FlexibleDataTransferObject
{
    use ParsesDates;
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_SupportingDocument;

    public ?ConditionOwnerApplicationInstructions $conditionOwner;

    public ?ConditionStatusApplicationInstructions $conditionStatus;

    public ?string $conditionType;

    public ?CarbonInterface $createdDateTime;

    public ?YesNo $docRequirement;

    public ?string $loanConditionText;

    public ?PreConditionToStageApplicationInstructions $preconditionToState;

    public ?CarbonInterface $udpatedDateTime;

    /** @var \App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Update\Status\Condition\Prodct[]|null */
    public ?array $product;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'conditionOwner' => ConditionOwnerApplicationInstructions::tryFrom(data_get($parameters, 'conditionOwner')),
            'conditionStatus' => ConditionStatusApplicationInstructions::tryFrom(data_get($parameters, 'conditionStatus')),
            'createdDateTime' => $this->parseDate(data_get($parameters, 'createdDateTime')),
            'preconditionToState' => PreConditionToStageApplicationInstructions::tryFrom(data_get($parameters, 'preconditionToState')),
            'updatedDateTime' => $this->parseDate(data_get($parameters, 'updatedDateTime')),
        ]));
    }
}
