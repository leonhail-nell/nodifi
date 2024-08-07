<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Instructions\ApplicationInstructions\Submit;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\ConditionResponseStatus;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Condition extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_SupportingDocument;

    public ?string $conditionResponseDescription;

    public ?ConditionResponseStatus $conditionResponseStatus;

    public ?string $loanConditionText;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'conditionResponseStatus' => ConditionResponseStatus::tryFrom(data_get($parameters, 'conditionResponseStatus')),
        ]));
    }
}
