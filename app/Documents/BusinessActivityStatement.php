<?php

declare(strict_types=1);

namespace App\Documents;

use App\Calculators\Data\Bas\BasCalculatorOutput;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use Illuminate\Support\Facades\Auth;

class BusinessActivityStatement implements Document, CanGeneratePdf
{
    use DefaultPdfGenerator;

    public function __construct(
        private string $name,
        private string $description,
        private BasCalculatorOutput $calculations,
    ) {
    }

    public function name(): string
    {
        return sprintf(
            'Business Activity Statement for %s',
            $this->name
        );
    }

    public function pdfTemplate(): string
    {
        return 'pdf.business-activity-statement';
    }

    public function data(): array
    {
        return [
            'logoPath' => Auth::user()?->defaultGroup?->logoPath(),
            'name' => $this->name,
            'description' => $this->description,
            'calculations' => $this->calculations,
        ];
    }
}
