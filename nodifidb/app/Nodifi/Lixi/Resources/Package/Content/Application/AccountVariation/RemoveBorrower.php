<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation;

use App\Nodifi\Lixi\LixiDataTransferObject;

class RemoveBorrower extends LixiDataTransferObject
{
    public ?string $x_Borrower;

    public function references(): array
    {
        return [
            'x_Borrower',
        ];
    }
}
