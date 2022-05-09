<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Security extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Security;
}
