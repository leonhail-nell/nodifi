<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

class StatementOfPosition implements CanGeneratePdf, Document
{
    public function __construct(
        private string $name,
        private ?string $logoPath,
        private Input $input,
    ) {}

    public function name(): string
    {
        return "Statement of Position for {$this->name}";
    }

    public function pdfTemplate(): string
    {
        return 'pdf.statement-of-position';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'calculatorName' => $this->name,
            'input' => $this->input,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
