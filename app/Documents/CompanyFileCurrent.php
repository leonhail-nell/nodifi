<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Concerns\RendersImages;
use App\Documents\Contracts\CanGeneratePdf;
use App\Documents\Contracts\Document;
use App\Documents\Enums\PdfGenerator;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;
use App\Models\Application\Group;

class CompanyFileCurrent implements CanGeneratePdf, Document
{
    use RendersImages;

    public function __construct(
        private ?Group $group,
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
            'logoPath' => $this->groupDocumentLogoUrl($this->group),
            'companyFileCurrentData' => $this->companyFileCurrentData,
        ];
    }

    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Gotenberg;
    }
}
