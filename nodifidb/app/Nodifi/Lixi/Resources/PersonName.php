<?php

namespace App\Nodifi\Lixi\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PersonName extends FlexibleDataTransferObject
{
    public ?string $nameTitle;

    public ?string $firstName;

    public ?string $middleNames;

    public ?string $surname;
}
