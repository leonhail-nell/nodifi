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
        $tenant = tenant();

        return new self(
            primaryColour: $user?->defaultGroup->settings->theme->primaryColour
                ?? data_get($tenant, 'theme.primary_colour') ?: '#327E73',
            secondaryColour: $user?->defaultGroup->settings->theme->secondaryColour
                ?? data_get($tenant, 'theme.secondary_colour') ?: '#416A9F',
            tertiaryColour: $user?->defaultGroup->settings->theme->tertiaryColour
                ?? data_get($tenant, 'theme.tertiary_colour') ?: '#EA9B7B',
        );
    }
}
