<?php

declare(strict_types=1);

namespace App\View\Components\CreditPapers;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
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
        [$primaryBorrower, $otherStructures] = $this
            ->primaryPartStructures($this->creditPaper)
            ->partition->isApplicant();

        return view('components.credit-papers.entity-structures', [
            'primaryBorrowerRoleTree' => filled($primary = $primaryBorrower?->first())
                ? $this
                    ->buildApexTreeData($primary)
                    ->withRootNodeColours('#7f7f7f', '#ffffff')
                : null,
            'otherStructuresRoleTree' => $otherStructures?->map($this->buildApexTreeData(...)),
        ]);
    }

    private function buildApexTreeData(Part $part): ApexTreeData
    {
        return ApexTreeData::fromNodeData(NodeData::fromPart($part));
    }
}
