<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AssociationDetails extends FlexibleDataTransferObject
{
    public string $regid;

    public string $name;
}
