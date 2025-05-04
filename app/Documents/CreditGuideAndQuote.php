<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;

abstract class CreditGuideAndQuote implements CanGeneratePdf, Document
{
    use DefaultPdfGenerator;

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
}
