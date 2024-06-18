<?php

declare(strict_types=1);

namespace App\SMS\Data\Responses;

use App\Data\Data;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class TemplateCategory extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        #[DataCollectionOf(Template::class)]
        public DataCollection $templates,
    ) {
    }
}
