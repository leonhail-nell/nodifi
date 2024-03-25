<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\Data\Responses\BusinessData;
use App\Data\Data;
use App\Models\Application\Application;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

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
        return new static(
            applicationHasConsolidatedGroup: $application->loan->hasConsolidatedGroup(),
            availableBusinesses: BusinessData::collection($application
                ->businesses()
                ->attached()
                ->get()
            )
        );
    }
}
