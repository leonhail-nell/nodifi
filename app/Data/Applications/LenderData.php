<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Models\Application\Lender;
use Spatie\LaravelData\Data;

class LenderData extends Data
{
    public function __construct(
        public int $id,
        public string $name,
        public string $slug,
    ) {
    }

    public static function fromLender(Lender $lender): self
    {
        return new self(
            $lender->id,
            $lender->name,
            $lender->slug
        );
    }
}
