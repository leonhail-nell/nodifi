<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\WALE\Data\Input;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

class WeightedAverageLeaseExpiry implements Document, CanGeneratePdf
{
    public function __construct(
        private string $name,
        private ?string $logoPath,
        private Input $input,
    ) {
    }

    public function name(): string
    {
        return "Weighted Average Lease Expiry for {$this->name}";
    }

    public function pdfTemplate(): string
    {
        return 'pdf.weighted-average-lease-expiry';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'calculatorName' => $this->name,
            'input' => $this->input,
            'id' => 'standalone',
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::LaravelPdf;
    }
}
