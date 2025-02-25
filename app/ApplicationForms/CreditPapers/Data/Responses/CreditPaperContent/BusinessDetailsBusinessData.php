<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Business;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessDetailsBusinessData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $details,
        public bool $financialScorecard,
        public bool $financialAnalysis,
    ) {}

    public static function fromCreditPaperData(
        CreditPapers\BusinessData $businessData,
    ): self {
        $business = Business::findOrFail($businessData->id);

        return new self(
            id: $business->id,
            name: $business->display_name,
            details: $businessData->details,
            financialScorecard: $businessData->financialScorecard,
            financialAnalysis: $businessData->financialAnalysis,
        );
    }
}
