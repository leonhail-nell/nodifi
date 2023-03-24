<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AsicDocument extends FlexibleDataTransferObject
{
    public string $documentNumber;

    public string $dateReceived;

    public string $formCode;

    public string $description;

    /** @var \App\Nodifi\SimpleKyc\Verify\Resources\AsicDocumentDetailDescription[] */
    public array $detailDescription;
}
