<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\PAYG;

use App\Nodifi\Lixi\Enum\FrequencyShortList;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    public ?float $grossSalaryAmount;

    public ?FrequencyShortList $grossSalaryFrequency;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'grossSalaryFrequency' => FrequencyShortList::tryFrom(data_get($parameters, 'grossSalaryFrequency')),
        ]));
    }
}
