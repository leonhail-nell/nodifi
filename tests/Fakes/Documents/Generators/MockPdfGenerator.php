<?php

declare(strict_types=1);

namespace Tests\Fakes\Documents\Generators;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Contracts\PdfGeneratorInterface;
use App\Documents\Enums\PdfGenerator;

final readonly class MockPdfGenerator implements PdfGeneratorInterface
{
    public function __construct(
        private PdfGenerator $for,
        private string $content,
    ) {}

    public function generate(Document&CanGeneratePdf $document): string
    {
        return $this->content;
    }

    public function supports(): PdfGenerator
    {
        return $this->for;
    }
}
