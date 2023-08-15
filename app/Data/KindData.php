<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\Kind;
use Spatie\LaravelData\Data;

class KindData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
    ) {
    }

    public function fromKind(Kind $kind): KindData
    {
        return new self(
            $kind->id,
            $kind->name,
        );
    }
}
