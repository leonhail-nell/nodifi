<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\MasterAgreement;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AccountToIncorporate extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_ExistingAccount;

    public ?string $x_NewAccount;
}
