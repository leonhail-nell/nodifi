<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProposedScenarioData extends Data
{
    public function __construct(
        public bool $includeScenario,
        public ?string $id,
        public bool $servicing,
        public bool $commentary,
    ) {
    }
}
