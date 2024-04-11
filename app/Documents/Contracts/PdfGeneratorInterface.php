<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

use App\Documents\Enums\PdfGenerator;

interface PdfGeneratorInterface
{
    /**
     * @return string Output the PDF as a string.
     */
    public function generate(Document&CanGeneratePdf $document): string;

    /**
     * @return PdfGenerator Which PdfGenerator this implementation can create PDFs for
     */
    public function supports(): PdfGenerator;
}
