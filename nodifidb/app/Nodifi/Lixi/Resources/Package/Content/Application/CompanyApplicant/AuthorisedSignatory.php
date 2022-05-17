<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AuthorisedSignatory extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Signatory;

    public ?string $positionTitle;
}
