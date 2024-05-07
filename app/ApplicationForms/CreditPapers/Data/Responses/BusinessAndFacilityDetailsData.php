<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessAndFacilityDetailsData extends Data
{
    public function __construct(
        public bool $applicationHasConsolidatedGroup,
        #[DataCollectionOf(BusinessData::class)]
        public DataCollection $availableBusinesses,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        $partTree = PartTree::make($application);

        return new static(
            applicationHasConsolidatedGroup: $partTree->hasConsolidatedGroup(),
            availableBusinesses: BusinessData::collection($partTree->businesses())
        );
    }
}
