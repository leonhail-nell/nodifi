<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class ContributingValuation extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $x_Valuation;

    public function references(): array
    {
        return [
            'x_Valuation',
        ];
    }
}
