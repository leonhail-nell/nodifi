<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\Proportions;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Borrowers extends FlexibleDataTransferObject
{
    public ?Proportions $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers\Owner[]|null */
    public ?array $owner;
}
