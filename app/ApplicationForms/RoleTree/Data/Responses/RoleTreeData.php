<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds;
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
        return new static(
            hasConsolidatedGroup: $application->loan->hasConsolidatedGroup(),
            consolidatedGroupName: $application->loan->consolidated_group_name,
            structures: NodeData::collection($application
                ->loan
                ->childParts
                ->filter(fn ($part) => in_array($part->kind_type, [
                    Kinds\Part::applicant(),
                    Kinds\Part::specialPurposeVehicle(),
                ]))
                ->values()
            )
        );
    }
}
