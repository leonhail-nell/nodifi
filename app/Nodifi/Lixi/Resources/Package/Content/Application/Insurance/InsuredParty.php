<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Insurance;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
