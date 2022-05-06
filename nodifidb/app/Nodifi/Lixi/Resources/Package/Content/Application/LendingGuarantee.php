<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuarantee extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor[] */
    public $guarantor;
}
