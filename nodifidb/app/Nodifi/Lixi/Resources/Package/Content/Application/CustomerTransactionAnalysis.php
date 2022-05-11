<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CustomerTransactionAnalysis extends FlexibleDataTransferObject
{
    public string $uniqueID;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\CategorySet[] */
    public array $categorySet;

    /** @var \App\Nodifi\Lixi\Resources\Transaction[] */
    public array $transaction;
}
