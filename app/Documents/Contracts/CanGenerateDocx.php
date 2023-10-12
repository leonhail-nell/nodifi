<?php

declare(strict_types=1);

namespace App\Documents\Contracts;

use SplFileInfo;

interface CanGenerateDocx
{
    /**
     * @return SplFileInfo|null The docx file that has been generated.
     */
    public function generate(): ?SplFileInfo;
}
