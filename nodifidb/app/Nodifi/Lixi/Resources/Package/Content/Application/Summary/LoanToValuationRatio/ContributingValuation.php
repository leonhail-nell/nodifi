<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\LoanToValuationRatio;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ContributingValuation extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Valuation;
}
