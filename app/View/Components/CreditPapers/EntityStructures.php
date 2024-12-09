<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\CreditPaper;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\ApexTree\Node as ApexTreeData;
use App\View\Components\CreditPapers\Concerns\InteractsWithCreditPaperReports;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EntityStructures extends Component
{
    use InteractsWithCreditPaperReports;

    public function __construct(
        private CreditPaper $creditPaper,
        private PartTree $partTree,
    ) {}

    public function render(): View|Closure|string
    {
        if (! $this->shouldDisplayEntityStructures($this->creditPaper, $this->partTree)) {
            return '';
        }

        $primaryBorrowerRoleTree = ApexTreeData::fromNodeData(
            NodeData::fromPart($this->partTree->primaryStructure())
        )->withRootNodeColours('#7f7f7f', '#ffffff');

        $otherStructuresRoleTree = $this->partTree
            ->specialPurposeVehicles()
            ->map(NodeData::fromPart(...))
            ->map(ApexTreeData::fromNodeData(...));

        return view('components.credit-papers.entity-structures', [
            'primaryBorrowerRoleTree' => $primaryBorrowerRoleTree,
            'otherStructuresRoleTree' => $otherStructuresRoleTree,
        ]);
    }
}
