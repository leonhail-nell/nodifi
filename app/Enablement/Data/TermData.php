<?php

declare(strict_types=1);

namespace App\Enablement\Data;

use App\Models\Application\Term;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TermData extends Data
{
    public function __construct(
        public string $id,
        public string $slug,
        public string $content,
    ) {}

    public static function fromTerm(Term $term): self
    {
        return new self(
            $term->id,
            $term->slug ?? '',
            $term->content,
        );
    }
}
