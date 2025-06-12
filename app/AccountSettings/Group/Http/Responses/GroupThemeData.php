<?php

declare(strict_types=1);

namespace App\AccountSettings\Group\Http\Responses;

use App\Data\Data;
use App\Models\Application\Group;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class GroupThemeData extends Data
{
    public function __construct(
        public string $primary,
        public string $secondary,
        public string $tertiary,
        public BrandingData $branding,
        public SidebarThemeData $sidebar,
    ) {}

    public static function fromGroup(Group $group): self
    {
        return new self(
            primary: $group->settings->theme->primaryColour ?? '#201547',
            secondary: $group->settings->theme->secondaryColour ?? '#685BC7',
            tertiary: $group->settings->theme->tertiaryColour ?? '#009CDE',
            branding: BrandingData::fromGroupThemeData($group->settings->theme),
            sidebar: SidebarThemeData::fromGroupThemeData($group->settings->theme),
        );
    }
}
