<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use SimpleXMLElement;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ManufacturerData extends Data
{
    public function __construct(
        public string $code,
        public string $name,
    ) {
    }

    public static function fromXml(SimpleXMLElement $element): static
    {
        return static::from([
            'code' => (string) $element->code,
            'name' => (string) $element->name,
        ]);
    }
}
