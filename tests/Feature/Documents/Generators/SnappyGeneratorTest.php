<?php

declare(strict_types=1);

namespace Tests\Feature\Documents\Generators;

use App\Documents\Exceptions\DocumentGenerationFailed;
use App\Documents\Generators\SnappyGenerator;
use App\Documents\TaxInvoiceRequest;
use App\Models\Application\Application;
use Tests\TenantedTestCase;

class SnappyGeneratorTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_generates_a_pdf(): void
    {
        $application = Application::factory()->create();

        /** @var \App\Documents\Generators\SnappyGenerator */
        $generator = $this->app->make(SnappyGenerator::class);

        $output = $generator->generate(new TaxInvoiceRequest($application));

        $this->assertNotEmpty($output);
    }

    /**
     * @test
     */
    public function it_fails_if_no_blade_template_is_found(): void
    {
        $this->expectException(DocumentGenerationFailed::class);
        $this->expectExceptionCode(DocumentGenerationFailed::TEMPLATE_DOES_NOT_EXIST);

        $application = Application::factory()->create();

        /** @var \App\Documents\Generators\SnappyGenerator */
        $generator = $this->app->make(SnappyGenerator::class);

        $generator->generate(new DocumentWithoutTemplate($application));
    }

    /**
     * @test
     */
    public function it_generates_without_a_footer(): void
    {
        $application = Application::factory()->create();

        /** @var \App\Documents\Generators\SnappyGenerator */
        $generator = $this->app->make(SnappyGenerator::class);

        $output = $generator->generate(new DocumentWithoutAFooter($application));

        $this->assertNotEmpty($output);
    }
}

class DocumentWithoutTemplate extends TaxInvoiceRequest
{
    public function pdfTemplate(): string
    {
        return 'not-a-template';
    }
}

class DocumentWithoutAFooter extends TaxInvoiceRequest
{
    public function pdfTemplate(): string
    {
        return 'pdf.test-document';
    }
}
