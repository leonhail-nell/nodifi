<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Group;

class BusinessActivityStatement implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private BasCalculatorInput $input,
        private ?Group $group,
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
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'calculatorName' => $this->input->name,
            'input' => $this->input,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
