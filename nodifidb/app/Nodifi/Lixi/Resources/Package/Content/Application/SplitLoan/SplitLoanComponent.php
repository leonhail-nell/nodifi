<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SplitLoan;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class SplitLoanComponent extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Liability;

    public ?string $x_LoanDetails;

    public function references(): array
    {
        return [
            'x_Liability',
            'x_LoanDetails',
        ];
    }
}
