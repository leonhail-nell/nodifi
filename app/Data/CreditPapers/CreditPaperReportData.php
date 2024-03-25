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
}
