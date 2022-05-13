<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Applicants extends FlexibleDataTransferObject
{
    public ?float $aggregatedCreditImpairmentAmount;

    public ?Polar $creditImpairment;

    public ?int $numberOfCreditImpairmentEvents;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'creditImpairment' => Polar::tryFrom(data_get($parameters, 'creditImpairment')),
        ]));
    }
}
