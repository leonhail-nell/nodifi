<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\CommercialScenario;

class ProposedScenarioData extends Data
{
    public function __construct(
        public bool $includeScenario = false,
        public ?string $id = null,
        public bool $servicing = false,
        public bool $commentary = false,
    ) {
    }

    public function forScenario(?CommercialScenario $scenario): self
    {
        return new static(
            id: $scenario?->id,
            includeScenario: $this->includeScenario,
            servicing: $this->servicing,
            commentary: $this->commentary
        );
    }
}
