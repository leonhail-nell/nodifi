<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SecurityAgreement extends FlexibleDataTransferObject
{
    public ?YesNo $held;

    public ?string $type;

    public ?YesNo $toBeDischarged;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'held' => YesNo::tryFrom(data_get($parameters, 'held')),
        ]));
    }
}
