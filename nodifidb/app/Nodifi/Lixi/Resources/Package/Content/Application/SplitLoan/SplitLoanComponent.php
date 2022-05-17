<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\SplitLoan;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class SplitLoanComponent extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Liability;

    public ?string $x_LoanDetails;
}
