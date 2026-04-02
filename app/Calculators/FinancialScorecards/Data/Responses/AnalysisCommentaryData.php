<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\Ai\Data\FinancialAnalysisCommentary\GeneratedCommentaryData;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AnalysisCommentaryData extends Data
{
    public function __construct(
        public FinancialAnalysisSection $section,
        public string $commentary,
    ) {}

    public static function fromGeneratedCommentaryData(GeneratedCommentaryData $commentaryData)
    {
        return new self(
            $commentaryData->section,
            $commentaryData->commentary
        );
    }
}
