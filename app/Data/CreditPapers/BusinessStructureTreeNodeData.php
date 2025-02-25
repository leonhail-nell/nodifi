<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\Part;

class BusinessStructureTreeNodeData extends Data
{
    public function __construct(
        public string $id,
        public bool $enabled = true,
    ) {}

    public function fromPart(Part $part): self
    {
        return new self(
            id: $part->id,
        );
    }
}
