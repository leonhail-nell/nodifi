<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\YesNo;

class SecurityAgreement extends LixiDataTransferObject
{
    public ?YesNo $held;

    public ?YesNo $toBeDischarged;

    public ?string $type;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'held' => YesNo::tryFrom(data_get($parameters, 'held')),
        ]));
    }
}
