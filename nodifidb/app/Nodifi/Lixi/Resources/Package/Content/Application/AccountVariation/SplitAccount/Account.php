<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\AccountVariation\SplitAccount;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Account extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_AccountDetails;

    public function references(): array
    {
        return [
            'x_AccountDetails',
        ];
    }
}
