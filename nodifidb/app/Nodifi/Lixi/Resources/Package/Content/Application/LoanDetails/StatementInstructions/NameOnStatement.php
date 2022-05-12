<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NameOnStatement extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Applicant;
}
