<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\LixiDataTransferObject;

class StatementInstructions extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\StatementInstructions\NameOnStatement[]|null */
    public ?array $nameOnStatement;
}
