<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Publisher;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Software extends LixiDataTransferObject
{
    public ?string $description;

    public ?string $environment;

    public ?string $LIXICode;

    public ?string $name;

    public ?string $technicalEmail;

    public ?string $version;
}
