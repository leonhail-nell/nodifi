<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Part;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessStructureTreeNodeData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $enabled,
    ) {}

    public static function fromCreditPaperData(
        CreditPapers\BusinessStructureTreeNodeData $businessStructureTreeNode,
    ): self {
        $part = Part::findOrFail($businessStructureTreeNode->id);

        return new self(
            id: $part->id,
            name: $part->child?->display_name ?? '',
            enabled: $businessStructureTreeNode->enabled,
        );
    }
}
