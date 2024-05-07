<?php

declare(strict_types=1);

namespace App\Data\Applications;

use App\Nodifi\Enum\Values\ApplicationStatus;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicationStatusData extends Data
{
    public function __construct(
        public ApplicationStatus $status,
        public array $stages,
    ) {
    }

    public static function fromStatus(string $status): self
    {
        return new static(
            ApplicationStatus::from($status),
            ApplicationStatus::from($status)->applicableStages()
        );
    }
}
