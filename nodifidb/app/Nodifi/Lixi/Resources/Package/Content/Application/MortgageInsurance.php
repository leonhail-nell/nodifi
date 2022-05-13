<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MortgageInsurance extends FlexibleDataTransferObject
{
    public ?Polar $capitalised;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'capitalised' => Polar::tryFrom(data_get($parameters, 'capitalised')),
        ]));
    }
}
