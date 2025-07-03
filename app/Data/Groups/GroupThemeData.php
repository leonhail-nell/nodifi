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
        public ?string $largeLightLogo,
        public ?string $largeDarkLogo,
        public ?string $smallLightLogo,
        public ?string $smallDarkLogo,
        public ?string $introducerPortalHeroImage,
        public ?string $sidebarColour,
        public ?string $sidebarTextColour,
        public ?string $sidebarContrastColour,
        public ?string $sidebarLogoPreference,
    ) {}

    public static function fromArray(array $parameters): GroupThemeData
    {
        return new self(
            $parameters['primaryColour'] ?? null,
            $parameters['secondaryColour'] ?? null,
            $parameters['tertiaryColour'] ?? null,
            $parameters['logoPath'] ?? null,
            $parameters['largeLightLogo'] ?? null,
            $parameters['largeDarkLogo'] ?? null,
            $parameters['smallLightLogo'] ?? null,
            $parameters['smallDarkLogo'] ?? null,
            $parameters['introducerPortalHeroImage'] ?? null,
            $parameters['sidebarColour'] ?? null,
            $parameters['sidebarTextColour'] ?? null,
            $parameters['sidebarContrastColour'] ?? null,
            $parameters['sidebarLogoPreference'] ?? null,
        );
    }
}
