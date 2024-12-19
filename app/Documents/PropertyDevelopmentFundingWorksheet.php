<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

class PropertyDevelopmentFundingWorksheet implements CanGeneratePdf, Document
{
    public function __construct(
        private Input $input,
        private ?string $logoPath,
    ) {}

    public function name(): string
    {
        return "Property Development Funding Worksheet for {$this->input->calculatorName}";
    }

    public function pdfTemplate(): string
    {
        return 'pdf.property-development-funding-worksheet';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'calculatorName' => $this->input->calculatorName,
            'input' => $this->input,
            'id' => 'standalone',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return config('features.gotenberg.enabled')
            ? PdfGenerator::Gotenberg
            : PdfGenerator::LaravelPdf;
    }
}
