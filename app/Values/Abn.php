<?php

declare(strict_types=1);

namespace App\Values;

use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Stringable;

final readonly class Abn implements Stringable
{
    use Makeable;

    public readonly string $formatted;

    public readonly string $value;

    public function __construct(string|null $value)
    {
        $this->value = Str::of($value)->toAbn()->toString();

        $this->validate();

        $this->formatted = preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{3})$/', '$1 $2 $3 $4', $this->value);
    }

    public function toString(bool $formatted = false): string
    {
        return $formatted ? $this->formatted : $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    private function validate(): void
    {
        // Validation of the ABN input happens in the toAbn macro,
        // meaning if the value is empty, it failed to validate.
        if (blank($this->value)) {
            throw new InvalidArgumentException("The ABN `{$this->value}` is invalid.");
        }
    }
}
