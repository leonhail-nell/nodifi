<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Input;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

class PropertyDevelopmentFundingWorksheet implements Document, CanGeneratePdf
{
    public function __construct(
        private string $calculatorName,
        private ?string $logoPath,
        private Input $input,
    ) {
    }

    public function name(): string
    {
        return sprintf(
            'Property Development Funding Worksheet for %s',
            $this->calculatorName
        );
    }

    public function pdfTemplate(): string
    {
        return 'pdf.property-development-funding-worksheet';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'calculatorName' => $this->calculatorName,
            'input' => $this->input,
            'id' => 'standalone',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::LaravelPdf;
    }
}
