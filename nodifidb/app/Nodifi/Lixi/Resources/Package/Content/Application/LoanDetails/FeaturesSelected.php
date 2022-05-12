<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Enum\Polar;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class FeaturesSelected extends FlexibleDataTransferObject
{
    public ?Polar $offset;

    public ?float $offsetPercentage;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'offset' => Polar::tryFrom(data_get($parameters, 'offset')),
        ]));
    }
}
