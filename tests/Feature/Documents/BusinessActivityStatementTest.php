<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;
use App\Models\Application\Calculator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Documents', 'Calculators');

it('generates a business activity statement', function () {
    Storage::fake();
    Date::setTestNow('2024-01-01');

    $document = new BusinessActivityStatement(
        input: Calculator::factory()->make()->input,
        logoPath: null
    );

    $documents = app(Documents::class);
    $documents->generatePdf($document)
        ->save('Test Business Activity Statement.pdf');

    expect($document->data())->toMatchSnapshot();
    expect($documents->content())->not()->toBeEmpty();
    Storage::assertExists('Test Business Activity Statement.pdf');
})->skip(
    conditionOrMessage: fn () => getenv('GITHUB_ACTIONS') === 'true' || config('puppeteer.skip_pdf_generation') === true,
    message: 'should not run in CI due to issues with getting browsershot/puppeteer installed and runnable, or explicitly skipped'
);
