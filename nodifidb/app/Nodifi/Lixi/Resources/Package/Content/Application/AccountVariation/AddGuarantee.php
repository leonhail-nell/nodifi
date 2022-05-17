<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AddGuarantee extends FlexibleDataTransferObject
{
    public ?string $x_LendingGuarantee;
}
