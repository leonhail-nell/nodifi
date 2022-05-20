<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class AccountToIncorporate extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_ExistingAccount;

    public ?string $x_NewAccount;

    public function references(): array
    {
        return [
            'x_ExistingAccount',
            'x_NewAccount',
        ];
    }
}
