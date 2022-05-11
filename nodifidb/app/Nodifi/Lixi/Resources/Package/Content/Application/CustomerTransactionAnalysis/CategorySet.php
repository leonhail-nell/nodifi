<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CategorySet extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    /** @var \App\Nodifi\Lixi\Resources\Transaction[] */
    public array $aggregatedTransactions;
}
