<?php

declare(strict_types=1);

namespace App\Documents;

use App\Documents\Enums\PdfGenerator;

trait DefaultPdfGenerator
{
    public function pdfGenerator(): PdfGenerator
    {
        return PdfGenerator::Snappy;
    }
}
