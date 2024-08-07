<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
