<?php

declare(strict_types=1);

namespace App\Ai\Actions;

use App\Ai\Agents\FinancialAnalysisCommentaryGenerator;
use App\Ai\Data\FinancialAnalysisCommentary\GeneratedCommentaryData;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Calculators\Data\FinancialAnalysisData;
use App\Models\Application\FinancialAnalysis;

final readonly class GenerateFinancialAnalysisCommentary
{
    public function __invoke(
        FinancialAnalysis $analysis,
        FinancialAnalysisSection $section,
    ): GeneratedCommentaryData {
        $data = FinancialAnalysisData::fromFinancialAnalysis($analysis);

        return GeneratedCommentaryData::fromSectionAndAgentResponse(
            section: $section,
            commentary: (new FinancialAnalysisCommentaryGenerator())
                ->prompt(
                    prompt: view(
                        $section->promptView(),
                        ['data' => $this->extractDataFromAnalysis($section, $data)],
                    )->render()
                )->text,
        );
    }

    private function extractDataFromAnalysis(FinancialAnalysisSection $section, FinancialAnalysisData $data): string
    {
        return match ($section) {
            FinancialAnalysisSection::Profitability => $data->profitability->data->toJson(),
            FinancialAnalysisSection::CashFlow => (string) json_encode([
                'cashFlows' => $data->cashFlow->cashFlowData->toArray(),
                'cashRatios' => $data->cashFlow->cashRatioData->toArray(),
            ]),
            FinancialAnalysisSection::FundingAndServicing => $data->fundingAndServicing->data->toJson(),
            FinancialAnalysisSection::BusinessValue => $data->businessValue->data->toJson(),
        };
    }
}
