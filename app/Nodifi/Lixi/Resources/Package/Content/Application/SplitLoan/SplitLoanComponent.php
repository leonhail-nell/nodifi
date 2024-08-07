<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SplitLoan;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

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
