<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions\NameOnStatement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StatementInstructions extends FlexibleDataTransferObject
{
    public ?NameOnStatement $nameOnStatement;
}
