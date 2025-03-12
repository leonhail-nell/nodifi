<?php

declare(strict_types=1);

namespace App\View\Components\Applications;

use App\ApplicationForms\RoleTree\Data\Responses\NodeData;
use App\Models\Application\Part;
use App\View\Components\ApexTree\Node as ApexTreeData;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class BusinessStructure extends Component
{
    public function __construct(
        private Part $part,
    ) {}

    public function render(): View|Closure|string
    {
        $structure = ApexTreeData::fromNodeData(NodeData::fromPart($this->part));

        if ($this->part->isApplicant()) {
            $structure = $structure->withRootNodeColours('#7f7f7f', '#ffffff');
        }

        return view('components.applications.business-structure', [
            'title' => $this->part->isApplicant()
                ? 'Primary Entity'
                : $structure->content->partKindName,
            'name' => $structure->content->entityName,
            'structure' => $structure,
        ]);
    }
}
