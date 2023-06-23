<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Assister;
use Spatie\LaravelData\Data;

class AssisterData extends Data
{
    public function __construct(
        public string $name,
        public string $slug
    ) {
    }

    public static function fromAssister(Assister $assister): self
    {
        return new self(
            $assister->name,
            $assister->slug->value
        );
    }
}
