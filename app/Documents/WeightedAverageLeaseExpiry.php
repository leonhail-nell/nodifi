<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\WALE\Data\Input;
use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Group;

class WeightedAverageLeaseExpiry implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private ?Group $group,
        private Input $input,
    ) {}

    public function name(): string
    {
        return "Weighted Average Lease Expiry for {$this->input->name}";
    }

    public function pdfTemplate(): string
    {
        return 'pdf.weighted-average-lease-expiry';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'calculatorName' => $this->input->name,
            'input' => $this->input,
            'id' => 'standalone',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
