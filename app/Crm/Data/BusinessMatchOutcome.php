<?php

declare(strict_types=1);

namespace App\Crm\Data;

use App\Models\Crm\Organisation;
use Illuminate\Support\Collection;

final readonly class BusinessMatchOutcome
{
    /**
     * @param  Collection<int, Organisation>  $candidates  Tied candidates when ambiguous; empty otherwise.
     */
    private function __construct(
        public readonly ?Organisation $organisation,
        public readonly Collection $candidates,
    ) {}

    public static function matched(Organisation $organisation): self
    {
        return new self($organisation, collect());
    }

    /**
     * @param  Collection<int, Organisation>  $candidates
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
        return ! is_null($this->organisation);
    }

    public function isAmbiguous(): bool
    {
        return is_null($this->organisation) && $this->candidates->isNotEmpty();
    }

    public function isUnmatched(): bool
    {
        return is_null($this->organisation) && $this->candidates->isEmpty();
    }
}
