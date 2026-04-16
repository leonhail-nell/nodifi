<?php

declare(strict_types=1);

use App\Ai\Actions\ExtractFromFinancialDocument;
use App\Ai\Agents\FinancialDocumentToScorecardCategoriesMapper;
use App\Calculators\Enums\FinancialScorecardImportCategory;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\TraceRun;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Ai\Providers\GeminiProvider;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutDefer;

uses(TenantedTestCase::class);

beforeEach(function () {
    withoutDefer();
    Storage::fake();
});

it('runs the extraction', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    $data = app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->create('Foo.pdf'));

    expect($data)
        ->years->first()->categories->get(0)->values->get(0)->scorecardCategory->toBe(
            FinancialScorecardImportCategory::OperatingRevenue,
        )
        ->years->first()->categories->get(0)->values->get(9)->scorecardCategory->toBe(
            FinancialScorecardImportCategory::DepreciationAndAmortisation,
        )
        ->years->first()->categories->get(0)->values->get(12)->scorecardCategory->toBe(
            FinancialScorecardImportCategory::InterestPaid,
        )
        ->years->first()->categories->get(0)->values->get(29)->scorecardCategory->toBe(
            FinancialScorecardImportCategory::NetProfitBeforeTax,
        );
});

it('traces the agent calls in the database', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->create('Foo.pdf'));

    expect(TraceRun::all())
        ->toHaveCount(1)
        ->get(0)->step_type->toBe(TraceStepType::LaravelAgent)
        ->get(0)->input_data->agent->toBe(FinancialDocumentToScorecardCategoriesMapper::class)
        ->get(0)->input_data->prompt->toBe('')
        ->get(0)->input_data->attachments->toEqual([
            'Foo.pdf',
        ])
        ->get(0)->input_data->provider->toBe(GeminiProvider::class)
        ->get(0)->input_data->model->not->toBeNull()
        ->get(0)->input_data->timeout->toBe(60)
        ->get(0)->output_data->invocationId->not->toBeNull()
        ->get(0)->output_data->response->toBe(json_encode(test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b')))
        ->get(0)->output_data->promptTokens->toBe(0)
        ->get(0)->output_data->completionTokens->toBe(0)
        ->get(0)->output_data->reasoningTokens->toBe(0)
        ->get(0)->output_data->cacheWriteInputTokens->toBe(0)
        ->get(0)->output_data->cacheReadInputTokens->toBe(0)
        ->get(0)->started_at->not->toBeNull()
        ->get(0)->finished_at->not->toBeNull()
        ->get(0)->getFiles()->toHaveCount(1);
});

it('stores an image', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->image('Foo.png'));

    $trace = TraceRun::first();

    expect($trace)
        ->getFiles()->toHaveCount(1)
        ->getFile()->toBe("trace-runs/{$trace->id}/Foo.png");
});

it('stores a file with no name', function () {
    FinancialDocumentToScorecardCategoriesMapper::fake([
        test()->fixture('ai/financial-document-to-scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->image(''));

    $trace = TraceRun::first();

    expect($trace)
        ->getFiles()->toHaveCount(1)
        ->getFile()->toBe("trace-runs/{$trace->id}/Unknown");
});
