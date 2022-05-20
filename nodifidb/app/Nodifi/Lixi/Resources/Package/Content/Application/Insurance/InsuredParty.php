<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class InsuredParty extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_InsuredParty;

    public function references(): array
    {
        return [
            'x_InsuredParty',
        ];
    }
}
