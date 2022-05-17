<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\FrequencyFull;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ChangeRepaymentFrequency extends FlexibleDataTransferObject
{
    public ?FrequencyFull $repaymentFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'repaymentFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'repaymentFrequency')),
        ]));
    }
}
