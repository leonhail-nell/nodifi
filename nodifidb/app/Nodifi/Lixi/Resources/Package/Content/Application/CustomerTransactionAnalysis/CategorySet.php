<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class CategorySet extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\CustomerTransactionAnalysis\CategorySet\AggregatedTransactions[]|null */
    public ?array $aggregatedTransactions;

    public ?string $categorySetName;
}
