<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AuthorisedSignatory extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $x_Signatory;

    public string $positionTitle;
}
