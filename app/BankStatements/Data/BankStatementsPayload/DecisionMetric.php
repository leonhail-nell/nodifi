<?php

declare(strict_types=1);

namespace App\BankStatements\Data\BankStatementsPayload;

use App\BankStatements\Enums\DecisionMetricType;
use App\Nodifi\Money\Money;
use Brick\Math\BigDecimal;

class DecisionMetric
{
    public function __construct(
        public string $id,
        public string $name,
        public string $descriptor,
        public ?DecisionMetricType $type,
        public mixed $value,
    ) {}

    public static function fromPayloadDecisionMetric(array $payload): self
    {
        return new self(
            id: $payload['id'],
            name: $payload['name'],
            descriptor: $payload['descriptor'],
            type: DecisionMetricType::tryFromNull($payload['type']),
            value: $payload['value'],
        );
    }

    public function asString(): string
    {
        if (is_array($this->value)) {
            return '';
        }

        return (string) $this->value;
    }

    public function asFloat(): float
    {
        if (is_array($this->value)) {
            return 0.0;
        }

        return (float) $this->value;
    }

    public function asMoney(): Money
    {
        if (
            $this->type === DecisionMetricType::Money
            && is_numeric($this->value)
        ) {
            return new Money($this->value);
        }

        return new Money();
    }

    public function asPercentage(): BigDecimal
    {
        if (
            $this->type === DecisionMetricType::Percentage
            && is_numeric($this->value)
        ) {
            return BigDecimal::of($this->value);
        }

        return BigDecimal::zero();
    }

    /**
     * @return array<\App\BankStatements\Data\BankStatementsPayload\KeyValue>
     */
    public function asKeyValuePairs(): array
    {
        if (! is_array($this->value)) {
            return [];
        }

        return array_map(
            fn ($key, $value) => KeyValue::make($key, $value),
            array_keys($this->value),
            array_values($this->value)
        );
    }
}
