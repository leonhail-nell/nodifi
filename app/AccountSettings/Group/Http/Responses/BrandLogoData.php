<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use App\Data\Groups as Groups;
use Illuminate\Support\Facades\Storage;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrandLogoData extends Data
{
    public function __construct(
        public LogoData $small,
        public LogoData $large,
        public ?string $crmLogo,
    ) {}

    public static function fromGroupThemeData(
        Groups\GroupThemeData $groupThemeData,
    ): self {
        return new self(
            small: new LogoData(
                light: $groupThemeData->smallLightLogo ? Storage::url($groupThemeData->smallLightLogo) : null,
                dark: $groupThemeData->smallDarkLogo ? Storage::url($groupThemeData->smallDarkLogo) : null,
            ),
            large: new LogoData(
                light: $groupThemeData->largeLightLogo ? Storage::url($groupThemeData->largeLightLogo) : null,
                dark: $groupThemeData->largeDarkLogo ? Storage::url($groupThemeData->largeDarkLogo) : null,
            ),
            crmLogo: $groupThemeData->logoPath ? Storage::url($groupThemeData->logoPath) : null,
        );
    }
}
