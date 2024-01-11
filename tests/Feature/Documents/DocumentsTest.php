<?php

declare(strict_types=1);

namespace Tests\Feature\Documents;

use App\Documents\Documents;
use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\TaxInvoiceRequest;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Storage;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Slow');

beforeEach(function () {
    Storage::fake();

    $this->documents = $this->app->make(Documents::class);
});

it('generates a document and returns content', function () {
    $application = Application::factory()->create();
    $document = new TaxInvoiceRequest($application);

    $this->assertNotEmpty($this->documents->generatePdf($document)->content());
});

it('generates a document and returns download response', function () {
    $application = Application::factory()->create();
    $document = new TaxInvoiceRequest($application);

    /** @var \Illuminate\Http\Response */
    $response = $this->documents->generatePdf($document)->download();

    $this->assertEquals($this->documents->content(), $response->content());
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    $this->assertEquals('attachment; filename="Tax Invoice Request for Application.pdf"', $response->headers->get('Content-Disposition'));
});

it('generates a document and returns inline response', function () {
    $application = Application::factory()->create();
    $document = new TaxInvoiceRequest($application);

    /** @var \Illuminate\Http\Response */
    $response = $this->documents->generatePdf($document)->inline();

    $this->assertEquals($this->documents->content(), $response->content());
    $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    $this->assertEquals('inline; filename="Tax Invoice Request for Application.pdf"', $response->headers->get('Content-Disposition'));
});

it('generates a document and saves', function () {
    $application = Application::factory()->create();
    $document = new TaxInvoiceRequest($application);

    $path = $this->documents->generatePdf($document)->save('my-special-report.pdf');

    $this->assertEquals($this->documents->content(), Storage::get($path));
    $this->assertEquals('my-special-report.pdf', $path);
    Storage::assertExists('my-special-report.pdf');
});

it('fails when the generation step is skipped', function () {
    $this->expectException(DocumentGenerationFailed::class);
    $this->expectExceptionCode(DocumentGenerationFailed::NO_DOCUMENT_GENERATED);

    $this->documents->download();
});
