<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SalesChannel;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Introducer extends LixiDataTransferObject
{
    public ?string $companyName;

    public ?string $contactName;

    public ?string $CRMReferenceNumber;

    public ?string $introducerID;
}
