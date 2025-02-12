<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\Data\Data;
use App\Models\Application\CommercialScenario;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CommercialScenarioRowData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public Money $proposedLending,
    ) {}

    public static function fromCommercialScenario(CommercialScenario $commercialScenario)
    {
        $commercialScenario->load([
            'commercialScenarioEntities.commercialScenarioFacilities',
        ]);

        return new self(
            id: $commercialScenario->id,
            name: $commercialScenario->name ?: 'Scenario',
            description: $commercialScenario->description ?: '',
            proposedLending: $commercialScenario->total_proposed_amount_financed,
        );
    }
}
