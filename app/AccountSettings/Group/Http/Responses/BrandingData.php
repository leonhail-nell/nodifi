<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use App\Data\Groups as Groups;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Storage;

#[TypeScript]
class BrandingData extends Data
{
    public function __construct(
        public BrandLogoData $logos,
        public ?string $introducerPortalHeroImage,
    ) {}

    public static function fromGroupThemeData(
        Groups\GroupThemeData $groupThemeData,
    ): self {
        return new self(
            logos: BrandLogoData::fromGroupThemeData($groupThemeData),
            introducerPortalHeroImage: $groupThemeData->introducerPortalHeroImage
                ? Storage::url($groupThemeData->introducerPortalHeroImage)
                : null,
        );
    }
}
