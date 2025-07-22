<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

final readonly class DynamicDocument implements CanGeneratePdf, Document
{
    public function __construct(
        private string $pdfTemplate,
        private string $name,
        private array $data,
    ) {}

    public function pdfTemplate(): string
    {
        return $this->pdfTemplate;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function data(): array
    {
        return $this->data;
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
