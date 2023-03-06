<?php

declare(strict_types=1);

namespace App\Nodifi\Support;

use App\Nodifi\Concerns\Makeable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class FullName
{
    use Makeable;

    /** @var \Illuminate\Support\Collection<string> */
    private Collection $names;

    public function __construct(private string $first, private string $middle = '', private string $last = '')
    {
        $this->names = Str::of($first)->trim()->explode(' ')
            ->concat(Str::of($middle)->trim()->explode(' '))
            ->concat(Str::of($last)->trim()->explode(' '))
            ->filter(fn ($name) => strlen($name));
    }

    public function firstName(): string
    {
        return $this->names->first(null, '');
    }

    public function lastName(): string
    {
        if ($this->names->count() <= 1) {
            return '';
        }

        return $this->names->last();
    }

    public function middleNames(): string
    {
        if ($this->names->count() <= 2) {
            return '';
        }

        return $this->names->splice(1, $this->names->count() - 2)->implode(' ');
    }
}
