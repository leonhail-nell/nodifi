<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Data;

use Illuminate\Database\Eloquent\Model;

class SpecificationMessageEntity
{
    public function __construct(
        public string $type,
        public string $id,
    ) {}

    public static function fromModel(Model $model): self
    {
        return new self(
            type: $model::class,
            id: (string) $model->getKey(),
        );
    }
}
