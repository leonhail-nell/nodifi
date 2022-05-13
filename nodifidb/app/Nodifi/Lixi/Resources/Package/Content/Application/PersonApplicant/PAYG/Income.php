<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\PAYG;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\FrequencyShortList;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $grossSalaryAmount;

    public ?FrequencyShortList $grossSalaryFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'grossSalaryFrequency' => FrequencyShortList::tryFrom(data_get($parameters, 'grossSalaryFrequency')),
        ]));
    }
}
