<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class RoleTreeData extends Data
{
    public function __construct(
        public bool $hasConsolidatedGroup,
        public string $consolidatedGroupName,
        public string $financialScorecardId,
        #[DataCollectionOf(NodeData::class)]
        public DataCollection $structures,
    ) {}

    public static function fromApplication(Application $application): self
    {
        $partTree = PartTree::make($application);

        $structures = collect()
            ->pushWhen(filled($primary = $application->loan?->primaryStructure()), $primary)
            ->push(...($application->loan?->specialPurposeVehicles() ?: []));

        return new static(
            hasConsolidatedGroup: (bool) $application->loan?->hasConsolidatedGroup(),
            consolidatedGroupName: $application->loan?->consolidated_group_name ?: '',
            financialScorecardId: static::getFinancialScorecardId($partTree, $application),
            structures: NodeData::collection($structures)
        );
    }

    public static function fromApplicationForCommercialIndividual(Application $application): self
    {
        $partTree = PartTree::make($application);

        $structures = collect($partTree->guarantors());

        return new self(
            hasConsolidatedGroup: false,
            consolidatedGroupName: '',
            financialScorecardId: '',
            structures: NodeData::collection($structures)
        );
    }

    private static function getFinancialScorecardId(PartTree $partTree, Application $application): string
    {
        if (! $application->loan?->hasConsolidatedGroup()) {
            return '';
        }

        return $application->calculators->first(
            fn (Calculator $calculator) => $calculator->isFinancialScorecard() && $calculator->isForApplication()
        )?->id ?: '';
    }
}
