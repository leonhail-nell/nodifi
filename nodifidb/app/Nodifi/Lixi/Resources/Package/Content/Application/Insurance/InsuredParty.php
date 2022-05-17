<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class InsuredParty extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_InsuredParty;
}
