<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Overview;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BranchStamp extends FlexibleDataTransferObject
{
    public ?YesNo $stampRequired;

    public ?YesNo $stamped;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'stampRequired' => YesNo::tryFrom(data_get($parameters, 'stampRequired')),
            'stamped' => YesNo::tryFrom(data_get($parameters, 'stamped')),
        ]));
    }
}
