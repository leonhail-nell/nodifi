<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;

abstract class CreditGuideAndQuote implements CanGeneratePdf, Document
{
    use DefaultPdfGenerator;

    public function __construct(
        private Application $application,
        private Person|Business $applicant,
    ) {}

    public function pdfTemplate(): string
    {
        return 'pdf.credit-guide-and-quote';
    }

    public function name(): string
    {
        return sprintf(
            'Credit Guide and Quote for Application %s and Applicant %s',
            $this->application->applicationName(),
            $this->applicant->name()
        );
    }
}
