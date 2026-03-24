<?php

declare(strict_types=1);

namespace App\Crm\Data;

use App\Models\Crm\Individual;
use Illuminate\Support\Collection;

final readonly class PersonMatchOutcome
{
    /**
     * @param  Collection<int, Individual>  $candidates  Tied candidates when ambiguous; empty otherwise.
     */
    private function __construct(
        public readonly ?Individual $individual,
        public readonly Collection $candidates,
    ) {}

    public static function matched(Individual $individual): self
    {
        return new self($individual, collect());
    }

    /**
     * @param  Collection<int, Individual>  $candidates
     */
    public static function ambiguous(Collection $candidates): self
    {
        return new self(null, $candidates);
    }

    public static function unmatched(): self
    {
        return new self(null, collect());
    }

    public function isMatched(): bool
    {
        return ! is_null($this->individual);
    }

    public function isAmbiguous(): bool
    {
        return is_null($this->individual) && $this->candidates->isNotEmpty();
    }

    public function isUnmatched(): bool
    {
        return is_null($this->individual) && $this->candidates->isEmpty();
    }
}
