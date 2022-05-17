<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SplitAccount;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Account extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_AccountDetails;
}
