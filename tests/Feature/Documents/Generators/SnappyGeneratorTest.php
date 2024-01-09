<?php

declare(strict_types=1);

namespace Tests\Feature\Documents\Generators;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Generators\SnappyGenerator;
use App\Documents\TaxInvoiceRequest;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('generates a pdf', function (): void {
    $application = Application::factory()->create();

    /** @var \App\Documents\Generators\SnappyGenerator */
    $generator = $this->app->make(SnappyGenerator::class);

    $output = $generator->generate(new TaxInvoiceRequest($application));

    $this->assertNotEmpty($output);
});

it('fails if no blade template is found', function (): void {
    $this->expectException(DocumentGenerationFailed::class);
    $this->expectExceptionCode(DocumentGenerationFailed::TEMPLATE_DOES_NOT_EXIST);

    $application = Application::factory()->create();

    /** @var \App\Documents\Generators\SnappyGenerator */
    $generator = $this->app->make(SnappyGenerator::class);

    $generator->generate(new class($application) extends TaxInvoiceRequest
    {
        public function pdfTemplate(): string
        {
            return 'not-a-template';
        }
    });
});

it('generates without a footer', function (): void {
    $application = Application::factory()->create();

    /** @var \App\Documents\Generators\SnappyGenerator */
    $generator = $this->app->make(SnappyGenerator::class);

    $output = $generator->generate(new class($application) extends TaxInvoiceRequest
    {
        public function pdfTemplate(): string
        {
            return 'pdf.test-document';
        }
    });

    $this->assertNotEmpty($output);
});
