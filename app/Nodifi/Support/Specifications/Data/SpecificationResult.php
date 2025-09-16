<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Data;

use Illuminate\Validation\ValidationException;

class SpecificationResult
{
    /**
     * @param  \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]  $messages
     */
    public function __construct(
        private bool $passes,
        private array $messages = [],
    ) {}

    public static function pass(array $messages): self
    {
        return new self(true, $messages);
    }

    public static function fail(array $messages): self
    {
        return new self(false, $messages);
    }

    public function passes(): bool
    {
        return $this->passes;
    }

    public function fails(): bool
    {
        return ! $this->passes();
    }

    /**
     * @return \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]
     */
    public function messages(): array
    {
        return $this->messages;
    }

    /**
     * @return \App\Nodifi\Support\Specifications\Data\SpecificationMessage[]
     */
    public function failures(): array
    {
        return collect($this->messages())
            ->filter->isFailure()
            ->values()
            ->all();
    }

    public function throwOnFailure(): void
    {
        if ($this->passes()) {
            return;
        }

        throw ValidationException::withMessages(collect($this->failures())
            ->mapToGroups(fn ($error) => [
                $error->name => $error->message,
            ])
            ->toArray()
        );
    }
}
