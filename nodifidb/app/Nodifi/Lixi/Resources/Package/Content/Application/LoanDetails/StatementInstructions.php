<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class StatementInstructions extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions\NameOnStatement[]|null */
    public ?array $nameOnStatement;
}
