<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Enums\EmploymentType;
use Spatie\LaravelData\Attributes\MapOutputName;

class EmployerData extends Data
{
    public function __construct(
        #[MapOutputName('scor:name')]
        public ?string $employerName = null,
    ) {
        if (blank($employerName)) {
            $this->employerName = null;
        }
    }

    public function with(): array
    {
        return [
            '_attributes' => [
                'type' => EmploymentType::Current->value,
            ],
        ];
    }
}
