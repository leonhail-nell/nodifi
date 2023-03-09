<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class FullName
{
    use Makeable;

    /** @var \Illuminate\Support\Collection<array-key, string> */
    private Collection $firstName;

    /** @var \Illuminate\Support\Collection<array-key, string> */
    private Collection $middleNames;

    /** @var \Illuminate\Support\Collection<array-key, string> */
    private Collection $lastName;

    /** @var \Illuminate\Support\Collection<array-key, string> */
    private Collection $names;

    public function __construct(private string $first, private ?string $middle = null, private ?string $last = null)
    {
        $this->firstName = $this->normalisedName($this->first);
        $this->middleNames = $this->normalisedName($this->middle ?: '');
        $this->lastName = $this->normalisedName($this->last ?: '');

        $this->names = $this->firstName
            ->concat($this->middleNames)
            ->concat($this->lastName);
    }

    public function firstName(): string
    {
        if ($this->middleNames->isEmpty() && $this->lastName->isEmpty()) {
            return $this->names->first(null, '') ?: '';
        }

        return $this->firstName->implode(' ');
    }

    public function lastName(): string
    {
        if (! is_null($this->last)) {
            return $this->lastName->implode(' ');
        }

        if ($this->names->count() <= 1) {
            return '';
        }

        return $this->names->last() ?: '';
    }

    public function middleNames(): string
    {
        if (! is_null($this->middle)) {
            return $this->middleNames->implode(' ');
        }

        if ($this->names->count() <= 2) {
            return '';
        }

        return $this->names->splice(1, $this->names->count() - 2)->implode(' ');
    }

    /**
     * @return \Illuminate\Support\Collection<array-key, string>
     */
    private function normalisedName(string $name)
    {
        return Str::of($name)
            ->trim()
            ->explode(' ')
            ->filter(fn ($name) => strlen($name));
    }
}
