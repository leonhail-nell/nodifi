<?php

namespace App\Nodifi\Lixi\Resources\Package\Publisher;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RelatedSoftware extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $LIXICode;

    public ?string $description;

    public ?string $environment;

    public ?string $name;

    public ?string $technicalEmail;

    public ?string $version;
}
