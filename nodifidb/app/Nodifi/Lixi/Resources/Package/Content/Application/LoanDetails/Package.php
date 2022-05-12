<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Package extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $code;

    public ?string $name;
}
