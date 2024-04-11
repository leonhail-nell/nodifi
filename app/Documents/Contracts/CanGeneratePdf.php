<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

use App\Documents\Enums\PdfGenerator;

interface CanGeneratePdf
{
    /**
     * @return string The path to the blade template that will generate this document.
     */
    public function pdfTemplate(): string;

    /**
     * @return PdfGenerator Which PDF generator should be used to generate this document.
     */
    public function pdfGenerator(): PdfGenerator;
}
