<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Group;

class StatementOfPosition implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private string $name,
        private ?Group $group,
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
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'calculatorName' => $this->name,
            'input' => $this->input,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
