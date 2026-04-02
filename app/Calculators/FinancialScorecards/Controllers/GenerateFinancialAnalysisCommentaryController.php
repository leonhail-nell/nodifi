<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Ai\Actions\GenerateFinancialAnalysisCommentary;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Calculators\FinancialScorecards\Concerns\ValidatesConsecutiveYears;
use App\Calculators\FinancialScorecards\Data\Responses\AnalysisCommentaryData;
use App\Models\Application\Application;
use App\Models\Application\Calculator;
use Illuminate\Validation\ValidationException;

final readonly class GenerateFinancialAnalysisCommentaryController
{
    use ValidatesConsecutiveYears;

    public function __invoke(
        Application $application,
        Calculator $calculator,
        FinancialAnalysisSection $section,
        GenerateFinancialAnalysisCommentary $generateFinancialAnalysisCommentary,
    ) {
        throw_if(
            is_null($calculator->analysis),
            ValidationException::withMessages([
                'analysis' => 'Financial analysis does not exist for this calculator.',
            ])
        );

        throw_if(
            ! self::hasMinimumConsecutiveYears($calculator->input->periods->toCollection(), requiredConsecutive: 2),
            ValidationException::withMessages([
                'section' => "The {$section->toLabel()} section requires at least 2 consecutive periods of data to generate commentary.",
            ])
        );

        return AnalysisCommentaryData::fromGeneratedCommentaryData(
            $generateFinancialAnalysisCommentary->__invoke(
                $calculator->analysis,
                $section
            )
        );
    }
}
