<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ResponsibleLending extends FlexibleDataTransferObject
{
    public ?YesNo $anticipatedChanges;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'anticipatedChanges' => YesNo::tryFrom(data_get($parameters, 'anticipatedChanges')),
        ]));
    }
}
