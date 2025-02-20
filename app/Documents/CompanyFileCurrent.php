<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;

class CompanyFileCurrent implements CanGeneratePdf, Document
{
    public function __construct(
        private ?string $logoPath,
        private CompanyFileCurrentData $companyFileCurrentData,
    ) {}

    public function name(): string
    {
        return 'Company File Current For ACN '.$this->companyFileCurrentData->company->number;
    }

    public function pdfTemplate(): string
    {
        return 'pdf.company-file-current';
    }

    public function data(): array
    {
        return [
            'logoPath' => $this->logoPath ?: '',
            'companyFileCurrentData' => $this->companyFileCurrentData,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
