<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TextData extends Data
{
    public function __construct(
        public string $text = '',
        public bool $enabled = false,
    ) {
    }
}
