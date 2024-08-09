<?php

declare(strict_types=1);

namespace App\Nodifi\Support\FinancialObjects;

use App\Models\Application\Income;
use App\Models\Application\Person;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;

/**
 * @method static self make(\App\Models\Application\Income $income)
 */
final class IncomeSplit
{
    use Makeable;

    public function __construct(
        private Income $income,
    ) {}

    public function split(?int $percentage = null): self
    {
        $percentage ??= $this->income->primary_income_split;
        $primary = $this->primaryPerson();
        $secondary = $this->secondaryPerson();

        return match (true) {
            $percentage === 100,
            filled($primary) && is_null($secondary) => $this->assignToPrimary(),
            $percentage === 0,
            is_null($primary) && filled($secondary) => $this->assignToSecondary(),
            filled($primary) && filled($secondary) => $this
                ->updatePercentage($percentage)
                ->syncPeople($primary, $secondary),
            default => $this
        };
    }

    public function assignToPrimary(): self
    {
        $this->updatePercentage(100);

        if ($primary = $this->primaryPerson()) {
            $this->syncPeople($primary);
        }

        return $this;
    }

    public function assignToSecondary(): self
    {
        $this->updatePercentage(0);

        if ($secondary = $this->secondaryPerson()) {
            $this->syncPeople($secondary);
        }

        return $this;
    }

    public function isSplit(): bool
    {
        return $this->income->primary_income_split > 0
            && $this->income->primary_income_split < 100;
    }

    public function primarySplit(): int
    {
        if (is_null($this->income->primary_income_split)) {
            return 100;
        }

        return $this->income->primary_income_split;
    }

    public function primarySplitAmount(): Money
    {
        return Money::make($this->income->investment_income)
            ->multipliedBy($this->primarySplit() * 0.01);
    }

    public function primarySplitMonthlyAmount(): Money
    {
        return $this->primarySplitAmount()->normaliseFrequency(
            current: $this->income->income_frequency ?: Frequency::monthly(),
            new: Frequency::monthly()
        );
    }

    public function secondarySplit(): int
    {
        return 100 - $this->primarySplit();
    }

    public function secondarySplitAmount(): Money
    {
        return Money::make($this->income->investment_income)
            ->multipliedBy($this->secondarySplit() * 0.01);
    }

    public function secondarySplitMonthlyAmount(): Money
    {
        return $this->secondarySplitAmount()->normaliseFrequency(
            current: $this->income->income_frequency ?: Frequency::monthly(),
            new: Frequency::monthly()
        );
    }

    private function primaryPerson(): ?Person
    {
        return $this->income->application?->primaryApplicant();
    }

    private function secondaryPerson(): ?Person
    {
        return $this->income->application?->people->first(fn ($person) => ! $person->isPrimaryApplicant());
    }

    private function updatePercentage(int $percentage): self
    {
        $this->income->update([
            'primary_income_split' => max(0, min(100, $percentage)),
        ]);

        return $this;
    }

    private function syncPeople(Person ...$people): self
    {
        $this->income->people()->sync(collect($people)->pluck('id'));

        return $this;
    }
}
