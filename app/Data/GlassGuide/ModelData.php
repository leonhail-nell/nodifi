<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use SimpleXMLElement;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ModelData extends Data
{
    public function __construct(
        public string $code,
        public string $name,
    ) {
    }

    public static function fromXml(SimpleXMLElement $element): static
    {
        return static::from([
            'code' => (string) $element->Code,
            'name' => (string) (isset($element->Name)) ? $element->Name : $element->NAME,
        ]);
    }
}
