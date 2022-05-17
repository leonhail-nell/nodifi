<?php

namespace App\Nodifi\Lixi\Resources\Types;

use App\Nodifi\Lixi\Enum\NameTitle;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonName extends FlexibleDataTransferObject
{
    public ?NameTitle $nameTitle;

    public ?string $firstName;

    public ?string $knownAs;

    public ?string $middleNames;

    public ?string $otherNameTitle;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
