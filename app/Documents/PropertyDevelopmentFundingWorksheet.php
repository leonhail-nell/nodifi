<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Group;

class PropertyDevelopmentFundingWorksheet implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private Input $input,
        private ?Group $group,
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
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'calculatorName' => $this->input->calculatorName,
            'input' => $this->input,
            'id' => 'standalone',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
