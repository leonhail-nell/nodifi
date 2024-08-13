<?php

declare(strict_types=1);

namespace App\Data\GlassGuide;

use SimpleXMLElement;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class KilometersAdjustmentData extends Data
{
    public function __construct(
        public int $adjustmentAmount,
        public int $adjustedActual,
    ) {}

    public static function fromXml(SimpleXMLElement $element)
    {
        return static::from([
            'adjustmentAmount' => (int) ((string) $element->AdjustmentAmount),
            'adjustedActual' => (int) ((string) $element->AdjustedActualKM),
        ]);
    }
}
