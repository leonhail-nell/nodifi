<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Data\CreditPapers\BusinessStructureTreeNodeData;
use App\Models\Application\CreditPaper;
use App\Models\Application\Part;
use App\View\Components\ApexTree\Node as ApexTreeData;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EntityStructures extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private readonly CreditPaper $creditPaper,
    ) {}

    public function render(): View|Closure|string
    {
        $enabledParts = Part::findMany(
            $this
                ->creditPaper
                ->report_data
                ->businessStructureTree
                ?->structures
                ?->toCollection()
                ->filter(fn (BusinessStructureTreeNodeData $node) => $node->enabled)
                ->pluck('id')
                ->all() ?? []
        );

        $primaryBorrower = $enabledParts->first(fn (Part $part) => $part->isApplicant());
        $otherStructures = $enabledParts->filter(fn (Part $part) => $part->isSpecialPurposeVehicle());

        return view('components.credit-papers.entity-structures', [
            'primaryBorrowerRoleTree' => $primaryBorrower
                ? $this
                    ->buildApexTreeData($primaryBorrower)
                    ->withRootNodeColours('#7f7f7f', '#ffffff')
                : null,
            'otherStructuresRoleTree' => $otherStructures->map($this->buildApexTreeData(...)),
        ]);
    }

    private function buildApexTreeData(Part $part): ApexTreeData
    {
        return ApexTreeData::fromNodeData(NodeData::fromPart($part));
    }
}
