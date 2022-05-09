<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Borrowers extends FlexibleDataTransferObject
{
    public string $proportions;

    /** @var \App\Nodifi\Lixi\Resources\Owner[] */
    public ?array $owner;
}
