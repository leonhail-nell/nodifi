<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Aggregator extends FlexibleDataTransferObject
{
    use UniquelyIdentified;

    public ?string $companyName;
}
