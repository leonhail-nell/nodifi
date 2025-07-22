<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;

abstract class CreditGuideAndQuote implements CanGeneratePdf, Document
{
    public function __construct(
        private string $applicantName,
    ) {}

    public function pdfTemplate(): string
    {
        return 'pdf.credit-guide-and-quote';
    }

    public function name(): string
    {
        return "Credit Guide and Quote for Applicant {$this->applicantName}";
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
