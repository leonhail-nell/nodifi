<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Concerns;

trait HasDescription
{
    public function description(): ?string
    {
        if (property_exists($this, 'description')) {
            return $this->description;
        }

        return null;
    }

    public function toSecurity(): array
    {
        return [
            'kind_id' => $this->purchaseKind()->value,
            'description' => $this->description(),
            'condition' => $this->condition?->toNodifi(),
            'year_of_manufacture' => $this->year,
            'make' => $this->make,
            'model' => $this->model,
        ];
    }
}
