<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\Enum\FrequencyFull;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ChangeRepaymentFrequency extends LixiDataTransferObject
{
    public ?FrequencyFull $repaymentFrequency;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'repaymentFrequency' => FrequencyFull::tryFrom(data_get($parameters, 'repaymentFrequency')),
        ]));
    }
}
