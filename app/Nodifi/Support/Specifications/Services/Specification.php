<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Services;

use App\Nodifi\Support\Specifications\Contracts;
use App\Nodifi\Support\Specifications\Data\SpecificationMessage;
use App\Nodifi\Support\Specifications\Data\SpecificationResult;

class Specification
{
    private bool $isFaked = false;

    private bool $shouldAlwaysPass = false;

    private bool $shouldAlwaysFail = false;

    private array $fakedMessages = [];

    public function run(Contracts\Specification $specification)
    {
        if ($this->isFaked && $this->shouldAlwaysFail) {
            return SpecificationResult::fail($this->fakedMessages);
        }

        if ($this->isFaked && $this->shouldAlwaysPass) {
            return SpecificationResult::pass($this->fakedMessages);
        }

        $messages = $specification->run();

        return new SpecificationResult(
            passes: collect($messages)
                ->filter->isFailure()
                ->isEmpty(),
            messages: $messages,
        );
    }

    public function fake(): self
    {
        $this->isFaked = true;

        return $this;
    }

    public function alwaysPass(): self
    {
        $this->shouldAlwaysFail = false;
        $this->shouldAlwaysPass = true;

        return $this;
    }

    public function alwaysFail(): self
    {
        $this->shouldAlwaysFail = true;
        $this->shouldAlwaysPass = false;

        return $this;
    }

    public function withMessages(SpecificationMessage ...$messages): self
    {
        $this->fakedMessages = $messages;

        return $this;
    }
}
