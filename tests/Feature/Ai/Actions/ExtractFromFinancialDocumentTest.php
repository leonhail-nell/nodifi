<?php

declare(strict_types=1);

use App\Ai\Actions\ExtractFromFinancialDocument;
use App\Ai\Agents\FinancialDocumentReader;
use App\Ai\Agents\ScorecardCategoriesMapper;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\TraceRun;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Laravel\Ai\Providers\GeminiProvider;
use Tests\TenantedTestCase;

use function Pest\Laravel\withoutDefer;

uses(TenantedTestCase::class);

beforeEach(function () {
    withoutDefer();
    Storage::fake();
});

it('runs the extraction', function () {
    FinancialDocumentReader::fake([
        test()->fixture('ai/financial-document-reader-example-b'),
    ]);

    ScorecardCategoriesMapper::fake([
        test()->fixture('ai/scorecard-categories-mapper-example-b'),
    ]);

    // These IDs are pulled from the mocked responses above. We fake them to
    // test the mapping of the extracted data to the categorised financial
    // scorecard data.
    $seq = 0;
    $ids = [
        '69c0811e19a70',
        '69c0811e19a59',
        '69c0811e19a86',
    ];
    Str::createUuidsUsing(function () use (&$seq, $ids) {
        return $ids[++$seq % 3];
    });

    $data = app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->create('Foo.pdf'));

    // As the sequence of IDs above repeats after three iterations,
    // the first three categories should be mapped:
    expect($data)
        ->years->first()->categories->get(0)->categories->get(0)->values->get(0)->scorecardCategories->all()->toEqual([
            'Net Profit Before Tax',
        ])
        ->years->first()->categories->get(0)->categories->get(0)->values->get(1)->scorecardCategories->all()->toEqual([
            'Depreciation & Amortisation',
        ])
        ->years->first()->categories->get(0)->categories->get(0)->values->get(2)->scorecardCategories->all()->toEqual([
            'Total Current Liabilities',
        ]);

    Str::createUuidsNormally();
});

it('traces the agent calls in the database', function () {
    FinancialDocumentReader::fake([
        test()->fixture('ai/financial-document-reader-example-b'),
    ]);

    ScorecardCategoriesMapper::fake([
        test()->fixture('ai/scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->create('Foo.pdf'));

    expect(TraceRun::all())
        ->toHaveCount(2)

        ->get(0)->step_type->toBe(TraceStepType::LaravelAgent)
        ->get(0)->input_data->agent->toBe(FinancialDocumentReader::class)
        ->get(0)->input_data->prompt->toBe('')
        ->get(0)->input_data->attachments->toEqual([
            'Foo.pdf',
        ])
        ->get(0)->input_data->provider->toBe(GeminiProvider::class)
        ->get(0)->input_data->model->not->toBeNull()
        ->get(0)->input_data->timeout->toBe(60)
        ->get(0)->output_data->invocationId->not->toBeNull()
        ->get(0)->output_data->response->toBe(json_encode(test()->fixture('ai/financial-document-reader-example-b')))
        ->get(0)->output_data->promptTokens->toBe(0)
        ->get(0)->output_data->completionTokens->toBe(0)
        ->get(0)->output_data->reasoningTokens->toBe(0)
        ->get(0)->output_data->cacheWriteInputTokens->toBe(0)
        ->get(0)->output_data->cacheReadInputTokens->toBe(0)
        ->get(0)->started_at->not->toBeNull()
        ->get(0)->finished_at->not->toBeNull()
        ->get(0)->getFiles()->toHaveCount(1)

        ->get(1)->step_type->toBe(TraceStepType::LaravelAgent)
        ->get(1)->input_data->agent->toBe(ScorecardCategoriesMapper::class)
        ->get(1)->input_data->prompt->not->toBe('')
        ->get(1)->input_data->prompt->not->toBeNull()
        ->get(1)->input_data->attachments->toEqual([])
        ->get(1)->input_data->provider->toBe(GeminiProvider::class)
        ->get(1)->input_data->model->not->toBeNull()
        ->get(1)->input_data->timeout->toBe(60)
        ->get(1)->output_data->invocationId->not->toBeNull()
        ->get(1)->output_data->response->toBe(json_encode(test()->fixture('ai/scorecard-categories-mapper-example-b')))
        ->get(1)->output_data->promptTokens->toBe(0)
        ->get(1)->output_data->completionTokens->toBe(0)
        ->get(1)->output_data->reasoningTokens->toBe(0)
        ->get(1)->output_data->cacheWriteInputTokens->toBe(0)
        ->get(1)->output_data->cacheReadInputTokens->toBe(0)
        ->get(1)->started_at->not->toBeNull()
        ->get(1)->finished_at->not->toBeNull();
});

it('stores an image', function () {
    FinancialDocumentReader::fake([
        test()->fixture('ai/financial-document-reader-example-b'),
    ]);

    ScorecardCategoriesMapper::fake([
        test()->fixture('ai/scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->image('Foo.png'));

    $trace = TraceRun::first();

    expect($trace)
        ->getFiles()->toHaveCount(1)
        ->getFile()->toBe("trace-runs/{$trace->id}/Foo.png");
});

it('stores a file with no name', function () {
    FinancialDocumentReader::fake([
        test()->fixture('ai/financial-document-reader-example-b'),
    ]);

    ScorecardCategoriesMapper::fake([
        test()->fixture('ai/scorecard-categories-mapper-example-b'),
    ]);

    app(ExtractFromFinancialDocument::class)->__invoke(UploadedFile::fake()->image(''));

    $trace = TraceRun::first();

    expect($trace)
        ->getFiles()->toHaveCount(1)
        ->getFile()->toBe("trace-runs/{$trace->id}/Unknown");
});
