<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LendingGuarantee extends FlexibleDataTransferObject
{
    use Sequenced;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee\Guarantor[]|null */
    public ?array $guarantor;
}
