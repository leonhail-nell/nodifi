<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class HeritageListing extends FlexibleDataTransferObject
{
    public ?YesNo $heritageListed;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'heritageListed' => YesNo::tryFrom(data_get($parameters, 'heritageListed')),
        ]));
    }
}
