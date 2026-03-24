<?php

declare(strict_types=1);

use App\Ai\Actions\ExtractFromFinancialDocument;
use App\Ai\Agents\FinancialDocumentReader;
use App\Ai\Agents\ScorecardCategoriesMapper;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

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
            'Total Current Liabilities',
        ])
        ->years->first()->categories->get(0)->categories->get(0)->values->get(1)->scorecardCategories->all()->toEqual([
            'Net Profit Before Tax',
        ])
        ->years->first()->categories->get(0)->categories->get(0)->values->get(2)->scorecardCategories->all()->toEqual([
            'Depreciation & Amortisation',
        ]);

    Str::createUuidsNormally();
});
