<?php

declare(strict_types=1);

use App\Ai\Actions\GenerateFinancialAnalysisCommentary;
use App\Ai\Agents\FinancialAnalysisCommentaryGenerator;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Models\Application as Models;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('returns a streamable response for each section', function (FinancialAnalysisSection $section) {
    FinancialAnalysisCommentaryGenerator::fake([
        'Generated commentary for '.$section->toLabel(),
    ]);

    $analysis = Models\FinancialAnalysis::factory()
        ->for(Models\Calculator::factory()->financialScorecard())
        ->create();

    $result = app(GenerateFinancialAnalysisCommentary::class)->__invoke($analysis, $section);

    expect($result)->toBeInstanceOf(StreamableAgentResponse::class);

    iterator_to_array($result);

    expect($result->text)->toContain('Generated commentary for '.$section->toLabel());
})->with(FinancialAnalysisSection::cases());
