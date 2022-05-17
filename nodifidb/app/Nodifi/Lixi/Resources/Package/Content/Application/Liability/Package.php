<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Liability;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Package extends FlexibleDataTransferObject
{
    public ?string $category;

    public ?string $code;

    public ?string $memberID;

    public ?string $name;

    public ?string $optionCode;

    public ?string $organisation;
}
