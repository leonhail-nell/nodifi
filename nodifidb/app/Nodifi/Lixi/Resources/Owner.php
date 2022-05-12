<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AccessType;
use App\Nodifi\Lixi\Enum\PreferredCorrespondence;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    use Sequenced;

    public string $x_Party;

    public ?AccessType $accessType;

    public ?float $percent;

    public ?PreferredCorrespondence $preferredCorrespondence;

    public ?string $relationshipTypeCode;
}
