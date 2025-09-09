<?php

declare(strict_types=1);

namespace App\AccountSettings\Theme\Data\Responses;

use App\Data\Data;
use App\User;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ThemeData extends Data
{
    public function __construct(
        public string $primaryColour,
        public string $secondaryColour,
        public string $tertiaryColour,
    ) {}

    public static function fromUser(?User $user): self
    {
        $theme = config('tenants.theme');

        return new self(
            primaryColour: $user?->defaultGroup->settings->theme->primaryColour
                ?? $theme['primary_colour'],
            secondaryColour: $user?->defaultGroup->settings->theme->secondaryColour
                ?? $theme['secondary_colour'],
            tertiaryColour: $user?->defaultGroup->settings->theme->tertiaryColour
                ?? $theme['tertiary_colour'],
        );
    }
}
