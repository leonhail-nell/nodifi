<?php

declare(strict_types=1);

namespace App\Data\Files;

use Spatie\LaravelData\Data;

final class FileResult extends Data
{
    public function __construct(
        public readonly string $filePath,
        public readonly ?string $fileUrl,
        public readonly array $pdfData = [],
    ) {}
}
