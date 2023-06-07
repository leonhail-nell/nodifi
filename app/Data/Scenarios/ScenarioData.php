<?php

declare(strict_types=1);

namespace App\Data\Scenarios;

use App\Models\Application\Application;
use DateTimeImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Data;

class ScenarioData extends Data
{
    public function __construct(
        public int $id,
        public string $user,
        public string $name,
        public DateTimeImmutable $created_at,
        public DateTimeImmutable $updated_at
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new self(
            $application->id,
            $application->owner?->username ?: '',
            $application->leads?->first()?->name ?: '',
            $application->created_at ?: Date::create(1970),
            $application->updated_at ?: Date::create(1970)
        );
    }
}
