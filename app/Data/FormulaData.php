<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\Application\Formula;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class FormulaData extends Data
{
    public function __construct(
        public readonly string $title,
        public readonly string $formula,
        public readonly string $subtitle,
    ) {}

    public static function fromFormula(Formula $formula): self
    {
        return new self(
            title: $formula->title,
            formula: $formula->formula,
            subtitle: $formula->subtitle ?: '',
        );
    }
}
