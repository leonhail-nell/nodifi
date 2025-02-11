<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Enums\EmploymentType;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Hidden;

class EmployerData extends Data
{
    public function __construct(
        #[Hidden]
        public EmploymentType $type,
        public ?string $name = null,
    ) {}

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['name'] = trim($properties->get('employerName') ?? '') ?: null;
        $properties['type'] = EmploymentType::Current;

        return $properties;
    }

    public function with(): array
    {
        return [
            '_attributes' => [
                'type' => $this->type->value,
            ],
        ];
    }
}
