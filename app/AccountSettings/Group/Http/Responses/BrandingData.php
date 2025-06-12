<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use App\Data\Groups as Groups;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrandingData extends Data
{
    public function __construct(
        public BrandLogoData $logos,
    ) {}

    public static function fromGroupThemeData(
        Groups\GroupThemeData $groupThemeData,
    ): self {
        return new self(
            BrandLogoData::fromGroupThemeData($groupThemeData)
        );
    }
}
