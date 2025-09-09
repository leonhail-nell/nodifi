<?php

declare(strict_types=1);

namespace App\Http\Resources\BrokerBible;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Knowledge\LenderFacet
 */
class LenderFacet extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'label' => $this->label(),
            'summary' => $this->summary,
        ];
    }

    public function label(): ?string
    {
        if ($this->type === 'asset-types') {
            return collect(explode("\n", $this->label ?: ''))
                ->map(fn ($value) => trim($value))
                ->unique(fn ($label) => strtolower($label))
                ->sort()
                ->implode("\n");
        }

        return $this->label;
    }
}
