<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

interface CanGeneratePdf
{
    /**
     * @return string The path to the blade template that will generate this document.
     */
    public function pdfTemplate(): string;
}
