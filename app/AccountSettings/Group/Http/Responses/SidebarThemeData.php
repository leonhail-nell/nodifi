<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use App\Data\Groups\GroupThemeData;
use App\Enums\BrandLogoPreference;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SidebarThemeData extends Data
{
    public function __construct(
        public string $main,
        public string $contrast,
        public string $contrastText,
        public BrandLogoPreference $logoPreference,
    ) {}

    public static function fromGroupThemeData(
        GroupThemeData $groupThemeData,
    ): self {
        return new self(
            main: $groupThemeData->sidebarColour ?? '#201547',
            contrast: $groupThemeData->sidebarContrastColour ?? '#FFFFFF',
            contrastText: $groupThemeData->sidebarTextColour ?? '#FFFFFF',
            logoPreference: BrandLogoPreference::tryFromNull($groupThemeData->sidebarLogoPreference) ?? BrandLogoPreference::Light,
        );
    }
}
