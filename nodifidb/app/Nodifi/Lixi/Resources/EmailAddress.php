<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EmailAddress extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $email;

    public ?Polar $primaryEmail;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'primaryEmail' => Polar::tryFrom(data_get($parameters, 'primaryEmail')),
        ]));
    }
}
