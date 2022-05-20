<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class NonBorrowingCompany extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_NonBorrowingCompany;

    public function references(): array
    {
        return [
            'x_NonBorrowingCompany',
        ];
    }
}
