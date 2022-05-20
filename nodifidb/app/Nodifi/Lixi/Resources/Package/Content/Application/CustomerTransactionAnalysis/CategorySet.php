<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;

class CategorySet extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\CategorySet\AggregatedTransactions[]|null */
    public ?array $aggregatedTransactions;

    public ?string $categorySetName;
}
