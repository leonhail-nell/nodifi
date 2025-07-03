<?php

declare(strict_types=1);

namespace App\BankStatements\Data\BankStatementsPayload;

use App\BankStatements\Enums\DecisionMetricId;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Payload
{
    /**
     * @param  \Illuminate\Support\Collection<\App\BankStatements\Data\BankStatementsPayload\DecisionMetric>  $decisionMetrics
     */
    public function __construct(
        public string $reference,
        public Collection $decisionMetrics,
    ) {}

    public static function empty(): self
    {
        return new self(
            reference: '',
            decisionMetrics: collect(),
        );
    }

    public static function fromPayload(array $payload): self
    {
        return new self(
            reference: $payload['reference'],
            decisionMetrics: collect($payload['decisionMetrics'])
                ->map(DecisionMetric::fromPayloadDecisionMetric(...))
                ->values(),
        );
    }

    public function merge(self $other): self
    {
        return new self(
            reference: sprintf('%s, %s', $this->reference, $other->reference),
            decisionMetrics: $this
                ->decisionMetrics
                ->map(fn ($metric) => ($other->decisionMetrics->contains('id', $metric->id))
                    ? $metric->merge($other->decisionMetrics->firstWhere('id', $metric->id))
                    : $metric
                ),
        );
    }

    public function findMetric(DecisionMetricId $id): ?DecisionMetric
    {
        return $this
            ->decisionMetrics
            ->first(fn ($metric) => $metric->id === $id->value);
    }

    public function findMetricAsMoney(DecisionMetricId $id): Money
    {
        return $this
            ->findMetric($id)
            ?->asMoney() ?: new Money();
    }

    public function findMetricAsPercentage(DecisionMetricId $id): BigDecimal
    {
        return $this
            ->findMetric($id)
            ?->asPercentage() ?: BigDecimal::zero();
    }

    public function findMetricAsInt(DecisionMetricId $id): int
    {
        return (int) $this
            ->findMetric($id)
            ?->asFloat() ?: 0;
    }

    /**
     * @return array<\App\BankStatements\Data\BankStatementsPayload\KeyValue>
     */
    public function findMetricAsKeyValuePairs(DecisionMetricId $id): array
    {
        return $this
            ->findMetric($id)
            ?->asKeyValuePairs() ?: [];
    }

    public function isCentrelink(): bool
    {
        return Str::startsWith($this->reference, config('services.bank_statements.centrelink.referral_code'));
    }

    public function isNotCentrelink(): bool
    {
        return ! $this->isCentrelink();
    }
}
