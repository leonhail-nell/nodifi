<?php

declare(strict_types=1);

namespace App\Ai\Data\FinancialAnalysisCommentary;

use App\Ai\Enums\FinancialAnalysisSection;
use Illuminate\Support\Str;

final readonly class GeneratedCommentaryData
{
    public function __construct(
        public FinancialAnalysisSection $section,
        public string $commentary,
    ) {}

    public static function fromSectionAndAgentResponse(
        FinancialAnalysisSection $section,
        string $commentary,
    ): self {
        return new self(
            section: $section,
            commentary: Str::markdown($commentary),
        );
    }
}
