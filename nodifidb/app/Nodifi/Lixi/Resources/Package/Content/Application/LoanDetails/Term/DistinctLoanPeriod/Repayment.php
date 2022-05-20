<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Repayment extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Repayment;

    public function references(): array
    {
        return [
            'x_Repayment',
        ];
    }
}
