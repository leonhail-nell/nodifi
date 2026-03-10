<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class BusinessStructureTreeData extends Data
{
    public function __construct(
        #[DataCollectionOf(BusinessStructureTreeNodeData::class)]
        public ?DataCollection $structures = null,
    ) {
        $this->structures ??= BusinessStructureTreeNodeData::collect([], DataCollection::class);
    }
}
