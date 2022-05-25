<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PersonName extends LixiDataTransferObject
{
    public ?string $firstName;

    public ?string $knownAs;

    public ?string $middleNames;

    public ?NameTitle $nameTitle;

    public ?string $otherNameTitle;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
