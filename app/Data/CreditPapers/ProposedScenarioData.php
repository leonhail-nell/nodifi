<?php

declare(strict_types=1);

namespace App\Data\CreditPapers;

use App\Data\Data;
use App\Models\Application\CommercialScenario;

class ProposedScenarioData extends Data
{
    public function __construct(
        public bool $includeScenario = true,
        public ?string $id = null,
        public bool $servicing = true,
        public bool $commentary = true,
        public bool $entitySummary = true,
        public bool $sourceAndFunds = true,
        public bool $facilitiesDetailsBreakdown = true,
    ) {}

    public function forScenario(?CommercialScenario $scenario): self
    {
        return new static(
            id: $scenario?->id,
            includeScenario: $this->includeScenario,
            servicing: $this->servicing,
            commentary: $this->commentary,
            entitySummary: $this->entitySummary,
            sourceAndFunds: $this->sourceAndFunds,
            facilitiesDetailsBreakdown: $this->facilitiesDetailsBreakdown,
        );
    }
}
