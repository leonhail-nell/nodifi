<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;

class CreditPaperReportData extends Data
{
    public function __construct(
        public DocumentSetupData $documentSetup,
        public BusinessAndFacilityData $businessAndFacility,
        public AnnexuresData $annexures,
    ) {
    }

    public static function fromDefaults(): self
    {
        return new static(
            documentSetup: DocumentSetupData::from(),
            businessAndFacility: BusinessAndFacilityData::from(),
            annexures: AnnexuresData::from()
        );
    }
}
