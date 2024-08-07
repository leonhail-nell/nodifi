<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
