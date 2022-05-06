<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonBorrowingCompany extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $x_NonBorrowingCompany;
}
