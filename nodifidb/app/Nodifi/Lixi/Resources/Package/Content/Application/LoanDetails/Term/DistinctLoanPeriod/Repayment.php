<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Repayment extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Repayment;
}
