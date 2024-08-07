<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LendingGuarantee;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AssociatedLoanAccount extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_AssociatedLoanAccount;

    public function references(): array
    {
        return [
            'x_AssociatedLoanAccount',
        ];
    }
}
