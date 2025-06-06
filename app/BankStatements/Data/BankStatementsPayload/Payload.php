<?php

declare(strict_types=1);

namespace App\BankStatements\Data\BankStatementsPayload;

use Illuminate\Support\Collection;

class Payload
{
    /**
     * @param  \Illuminate\Support\Collection<\App\BankStatements\Data\BankStatementsPayload\DecisionMetric>  $decisionMetrics
     */
    public function __construct(
        public string $reference,
        public Collection $decisionMetrics,
    ) {}

    public static function fromPayload(array $payload): self
    {
        return new self(
            reference: $payload['reference'],
            decisionMetrics: collect($payload['decisionMetrics'])
                ->map(DecisionMetric::fromPayloadDecisionMetric(...))
                ->values(),
        );
    }
}
