<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData;

use Spatie\DataTransferObject\DataTransferObject;

class DocumentsLodgedWithAsic extends DataTransferObject
{
    public string $documentNumber;

    public string $dateReceived;

    public string $formCode;

    public string $description;

    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplicationData\DetailDescription[] */
    public array $detailDescription;
}
