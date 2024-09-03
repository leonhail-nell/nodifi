<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Documents;
use App\Documents\Enums\PdfGenerator;
use Tests\Fakes\Documents\Generators\MockPdfGenerator;

trait MocksPdfGenerator
{
    public function mockPdfGeneratorWithNoContent(PdfGenerator $for): void
    {
        // The content cannot actually be empty otherwise DocumentGenerationFailed::noDocumentGenerated is thrown.
        $mock = new MockPdfGenerator($for, 'somecontent');
        $this->app
            ->when(Documents::class)
            ->needs(PdfGeneratorInterface::class)
            ->give(fn () => [$mock]);
    }
}
