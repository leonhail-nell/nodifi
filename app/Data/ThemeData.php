<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ThemeData extends Data
{
    public function __construct(
        public string $logo = 'lmg',
        public string $primaryColour = '#327E73',
        public string $secondaryColour = '#416A9F',
        public string $tertiaryColour = '#EA9B7B',
        public string $sidebarColour = '#E8E8E8',
        public string $sidebarTextColour = '#000000',
    ) {}
}
