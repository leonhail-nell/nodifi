<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

class RoleTreeData extends Data
{
    public function __construct(
        public bool $hasConsolidatedGroup,
        public string $consolidatedGroupName,
        #[DataCollectionOf(NodeData::class)]
        public DataCollection $structures,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        $partTree = PartTree::make($application);

        $structures = collect()
            ->pushWhen(filled($primary = $partTree->primaryStructure()), $primary)
            ->push(...$partTree->specialPurposeVehicles());

        return new static(
            hasConsolidatedGroup: $partTree->hasConsolidatedGroup(),
            consolidatedGroupName: $partTree->consolidatedGroupName(),
            structures: NodeData::collection($structures)
        );
    }
}
