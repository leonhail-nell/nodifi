<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses;

use App\Data\Data;
use App\Enums\CommercialLending\Product;
use App\Models\Application\CommercialScenarioFacility;

use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SourcesOfAdditionalFundsData extends Data
{
    public function __construct(
        public string $id,
        public string $key,
        public string $name,
        public ?Product $facility,
        public Money $additionalFunds,
        public string $useOfFunds,
    ) {}

    public static function fromCommercialScenarioFacility(CommercialScenarioFacility $facility): self
    {
        return new self(
            id: (string) $facility->id,
            key: $facility->key,
            name: $facility->commercialScenarioEntity->business->display_name ?? '',
            facility: $facility->proposed_product,
            additionalFunds: $facility->additional_funds,
            useOfFunds: $facility->use_of_funds,
        );
    }
}
