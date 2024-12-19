<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

class BusinessActivityStatement implements CanGeneratePdf, Document
{
    public function __construct(
        private BasCalculatorInput $input,
        private ?string $logoPath,
    ) {}

    public function name(): string
    {
        return "Business Activity Statement for {$this->input->name}";
    }

    public function pdfTemplate(): string
    {
        return 'pdf.business-activity-statement';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'calculatorName' => $this->input->name,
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
