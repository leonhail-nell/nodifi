<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title;

use App\Nodifi\Lixi\LixiDataTransferObject;

class SecurityInformation extends LixiDataTransferObject
{
    public ?string $authenticityToken;

    public ?string $securityNumber;
}
