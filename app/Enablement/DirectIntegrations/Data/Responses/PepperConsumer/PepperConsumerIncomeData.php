<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Data\Responses\PepperConsumer;

use App\Data\Data;
use App\Lenders\Integrations\Pepper\Enum\Consumer\IndustryType;
use App\Lenders\Integrations\Pepper\Enum\Occupation;
use App\Models\Application\Income;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PepperConsumerIncomeData extends Data
{
    public function __construct(
        public string $id,
        public string $jobTitle,
        public string $employerName,
        public ?Occupation $occupation,
        public ?IndustryType $industry,
    ) {}

    public static function fromIncome(Income $income): self
    {
        return new self(
            id: $income->id,
            jobTitle: $income->occupation ?: '',
            employerName: $income->entityName() ?: '',
            occupation: Occupation::tryFromNull($income->lender_pepper_occupation),
            industry: IndustryType::tryFromNull($income->lender_pepper_industry),
        );
    }
}
