<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Guarantor extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Guarantor;

    public function references(): array
    {
        return [
            'x_Guarantor',
        ];
    }
}
