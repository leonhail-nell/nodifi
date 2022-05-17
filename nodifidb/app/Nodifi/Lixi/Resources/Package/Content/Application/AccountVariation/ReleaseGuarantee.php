<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ReleaseGuarantee extends FlexibleDataTransferObject
{
    public ?string $x_LendingGuarantee;
}
