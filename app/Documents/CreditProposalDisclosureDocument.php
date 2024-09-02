<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Models\Application\Person;

abstract class CreditProposalDisclosureDocument implements CanGeneratePdf, Document
{
    use DefaultPdfGenerator;

    public function __construct(
        private Person $applicant,
    ) {}

    public function name(): string
    {
        return sprintf(
            'CPDD for %s',
            $this->applicant->name ?: 'Application'
        );
    }

    public function pdfTemplate(): string
    {
        return 'pdf.credit-proposal-disclosure-document';
    }
}
