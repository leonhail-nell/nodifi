<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Business;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $details,
        public bool $financialScorecard,
        public bool $financialAnalysis,
    ) {
    }

    public static function fromBusinessAndCreditPaperData(
        Business $business,
        CreditPapers\BusinessData $businessData,
    ): self {
        return new static(
            id: $business->id,
            name: $business->display_name,
            details: $businessData->details,
            financialScorecard: $businessData->financialScorecard,
            financialAnalysis: $businessData->financialAnalysis
        );
    }
}
