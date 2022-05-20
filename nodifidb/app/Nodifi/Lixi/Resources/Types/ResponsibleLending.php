<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class ResponsibleLending extends LixiDataTransferObject
{
    public ?YesNo $anticipatedChanges;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'anticipatedChanges' => YesNo::tryFrom(data_get($parameters, 'anticipatedChanges')),
        ]));
    }
}
