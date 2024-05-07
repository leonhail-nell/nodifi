<?php

declare(strict_types=1);

namespace App\Data\Groups;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupThemeData extends Data
{
    public function __construct(
        public ?string $primaryColour,
        public ?string $secondaryColour,
        public ?string $tertiaryColour,
        public ?string $logoPath,
        public ?string $sidebarColour,
        public ?string $sidebarTextColour,
    ) {
    }

    public static function fromArray(array $parameters): GroupThemeData
    {
        return new self(
            $parameters['primaryColour'] ?? null,
            $parameters['secondaryColour'] ?? null,
            $parameters['tertiaryColour'] ?? null,
            $parameters['logoPath'] ?? null,
            $parameters['sidebarColour'] ?? null,
            $parameters['sidebarTextColour'] ?? null,
        );
    }
}
