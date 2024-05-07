<?php

declare(strict_types=1);

namespace App\Data\Scenarios;

use App\Enums\YesNo;
use App\Models\Application\Application;
use DateTimeImmutable;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ScenarioData extends Data
{
    public function __construct(
        public string $id,
        public string $guid,
        public string $user,
        public string $name,
        public bool $financeForBusinessPurposes,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new self(
            $application->id,
            $application->guid,
            $application->owner?->username ?: '',
            $application->leads?->first()?->name ?: '',
            YesNo::fromBooleanValue($application->leads?->first()?->finance_for_business_purposes)?->toBoolean() ?: false,
            $application->created_at,
            $application->updated_at
        );
    }
}
