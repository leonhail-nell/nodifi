<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use SimpleXMLElement;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class VariantData extends Data
{
    public function __construct(
        public string $name,
    ) {
    }

    public static function fromXml(SimpleXMLElement $element): static
    {
        return static::from([
            'name' => (string) $element->Name,
        ]);
    }
}
