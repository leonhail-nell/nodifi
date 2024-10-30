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
    ) {}

    public static function fromApplication(Application $application): self
    {
        return $application->requiresBid()
            ? static::fromApplicationForBid($application)
            : static::fromApplicationForCpd($application);
    }

    public static function fromApplicationForBid(Application $application): self
    {
        return new self(
            preferences: PreferencesData::fromApplicationForBid($application),
            priorities: PrioritiesData::fromApplicationForBid($application),
        );
    }

    public static function fromApplicationForCpd(Application $application): self
    {
        return new self(
            preferences: PreferencesData::fromApplicationForCpd($application),
            priorities: PrioritiesData::fromApplicationForCpd($application),
        );
    }
}
