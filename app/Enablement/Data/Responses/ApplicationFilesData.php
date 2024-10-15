<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationFilesData extends Data
{
    public function __construct(
        public bool $boxReady,
        public string $boxFolder,
        public ?string $boxToken,
    ) {}
}
