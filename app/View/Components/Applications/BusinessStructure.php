<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use App\View\Components\ApexTree\Node as ApexTreeData;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BusinessStructure extends Component
{
    public function __construct(
        private Application $application,
    ) {}

    public function render(): View|Closure|string
    {
        $partTree = PartTree::make($this->application);

        if (is_null($partTree->primaryStructure())) {
            return '';
        }

        $primaryBorrowerRoleTree = ApexTreeData::fromNodeData(
            NodeData::fromPart($partTree->primaryStructure())
        )->withRootNodeColours('#7f7f7f', '#ffffff');

        $otherStructuresRoleTree = $partTree
            ->specialPurposeVehicles()
            ->map(NodeData::fromPart(...))
            ->map(ApexTreeData::fromNodeData(...));

        return view('components.applications.business-structure', [
            'primaryBorrowerRoleTree' => $primaryBorrowerRoleTree,
            'otherStructuresRoleTree' => $otherStructuresRoleTree,
        ]);
    }
}
