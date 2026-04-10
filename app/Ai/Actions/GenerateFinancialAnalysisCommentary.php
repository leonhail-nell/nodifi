<?php

declare(strict_types=1);

namespace App\Ai\Actions;

use App\Ai\Agents\FinancialAnalysisCommentaryGenerator;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Calculators\Data\FinancialAnalysisData;
use App\Models\Application\FinancialAnalysis;
use Laravel\Ai\Responses\StreamableAgentResponse;

final readonly class GenerateFinancialAnalysisCommentary
{
    public function __invoke(
        FinancialAnalysis $analysis,
        FinancialAnalysisSection $section,
    ): StreamableAgentResponse {
        $data = FinancialAnalysisData::fromFinancialAnalysis($analysis);

        return (new FinancialAnalysisCommentaryGenerator())
            ->stream(
                prompt: view(
                    $section->promptView(),
                    ['data' => $this->extractDataFromAnalysis($section, $data)],
                )->render()
            )->usingVercelDataProtocol();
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
