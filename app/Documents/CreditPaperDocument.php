<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper as CreditPaperModel;

class CreditPaperDocument implements Document, CanGeneratePdf
{
    public function __construct(
        private Application $application,
        private CreditPaperModel $creditPaper,
    ) {
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-paper';
    }

    public function name(): string
    {
        return sprintf(
            'Credit Paper (%s): %s',
            $this->creditPaper->id,
            $this->application->applicationName(),
        );
    }

    public function data(): array
    {
        return [];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::LaravelPdf;
    }
}
