<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
