<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Person;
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
        $business = Business::whereKey($businessData->id)
            ->firstOrFail();

        return new self(
            id: $business->id,
            name: $business->display_name,
            details: $businessData->details,
            financialScorecard: $businessData->financialScorecard,
            financialAnalysis: $businessData->financialAnalysis,
        );
    }

    public static function fromSPVCreditPaperData(
        CreditPapers\BusinessData $spvData,
    ): self {
        $person = Person::whereKey($spvData->id)
            ->firstOrFail();

        return new self(
            id: $person->id,
            name: $person->display_name,
            details: $spvData->details,
            financialScorecard: $spvData->financialScorecard,
            financialAnalysis: $spvData->financialAnalysis,
        );
    }
}
