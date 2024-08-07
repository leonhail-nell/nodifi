<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Publisher;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class RelatedSoftware extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $description;

    public ?string $environment;

    public ?string $LIXICode;

    public ?string $name;

    public ?string $technicalEmail;

    public ?string $version;
}
