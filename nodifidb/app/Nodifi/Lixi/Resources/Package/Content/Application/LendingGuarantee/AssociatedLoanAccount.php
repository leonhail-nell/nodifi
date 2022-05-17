<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AssociatedLoanAccount extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_AssociatedLoanAccount;
}
