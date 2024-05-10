<?php

declare(strict_types=1);

namespace App\ApplicationForms\PreferencesAndPriorities\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PreferencesAndPrioritiesData extends Data
{
    public function __construct(
        public PreferencesData $preferences,
        public PrioritiesData $priorities,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new static(
            preferences: PreferencesData::fromApplication($application),
            priorities: PrioritiesData::fromApplication($application),
        );
    }
}
