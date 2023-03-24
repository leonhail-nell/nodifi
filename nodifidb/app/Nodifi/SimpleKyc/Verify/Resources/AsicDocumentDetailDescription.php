<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AsicDocumentDetailDescription extends FlexibleDataTransferObject
{
    public string $formCode;

    public string $description;
}
