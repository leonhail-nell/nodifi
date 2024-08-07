<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class HeritageListing extends LixiDataTransferObject
{
    public ?YesNo $heritageListed;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'heritageListed' => YesNo::tryFrom(data_get($parameters, 'heritageListed')),
        ]));
    }
}
