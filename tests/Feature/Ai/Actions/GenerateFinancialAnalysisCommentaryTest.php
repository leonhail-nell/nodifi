<?php

declare(strict_types=1);

use App\Ai\Actions\GenerateFinancialAnalysisCommentary;
use App\Ai\Agents\FinancialAnalysisCommentaryGenerator;
use App\Ai\Data\FinancialAnalysisCommentary\GeneratedCommentaryData;
use App\Ai\Enums\FinancialAnalysisSection;
use App\Models\Application as Models;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutDefer;

uses(TenantedTestCase::class);

beforeEach(function () {
    withoutDefer();
});

it('generates commentary for each section', function (FinancialAnalysisSection $section) {
    FinancialAnalysisCommentaryGenerator::fake([
        'Generated commentary for '.$section->toLabel(),
    ]);

    $analysis = Models\FinancialAnalysis::factory()
        ->for(Models\Calculator::factory()->financialScorecard())
        ->create();

    $result = app(GenerateFinancialAnalysisCommentary::class)->__invoke($analysis, $section);

    expect($result)
        ->toBeInstanceOf(GeneratedCommentaryData::class)
        ->section->toBe($section)
        ->commentary->toContain(e('Generated commentary for '.$section->toLabel()));
})->with(FinancialAnalysisSection::cases());

it('converts markdown commentary to html', function () {
    FinancialAnalysisCommentaryGenerator::fake([
        "### Revenue Growth\n\n* Revenue grew by **39.92%** in 2023.\n* This is a positive trend.",
    ]);

    $analysis = Models\FinancialAnalysis::factory()
        ->for(Models\Calculator::factory()->financialScorecard())
        ->create();

    $result = app(GenerateFinancialAnalysisCommentary::class)->__invoke(
        $analysis,
        FinancialAnalysisSection::Profitability,
    );

    expect($result->commentary)
        ->toContain('<h3>Revenue Growth</h3>')
        ->toContain('<strong>39.92%</strong>')
        ->toContain('<li>');
});
