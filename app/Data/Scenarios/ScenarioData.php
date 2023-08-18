<?php

declare(strict_types=1);

namespace App\Data\Scenarios;

use App\Models\Application\Application;
use DateTimeImmutable;
use Spatie\LaravelData\Data;

class ScenarioData extends Data
{
    public function __construct(
        public int $id,
        public string $user,
        public string $name,
        public ?DateTimeImmutable $createdAt,
        public ?DateTimeImmutable $updatedAt
    ) {
    }

    public static function fromApplication(Application $application): self
    {
        return new self(
            $application->id,
            $application->owner?->username ?: '',
            $application->leads?->first()?->name ?: '',
            $application->created_at,
            $application->updated_at
        );
    }
}
