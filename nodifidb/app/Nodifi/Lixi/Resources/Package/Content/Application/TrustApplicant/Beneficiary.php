<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Beneficiary extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Beneficiary;
}
