<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class FacetsModelsResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isFacetsRequest()
            && $this->getQueryParam('facet') === 'model';
    }

    public function data(): array
    {
        $make = $this->getQueryParam('make') ?? 'Toyota';

        $models = match ($make) {
            'Toyota' => [
                ['value' => '4Runner', 'count' => 41],
                ['value' => '86', 'count' => 72],
                ['value' => 'Camry', 'count' => 356],
                ['value' => 'Corolla', 'count' => 489],
                ['value' => 'HiAce', 'count' => 213],
                ['value' => 'Hilux', 'count' => 567],
                ['value' => 'Kluger', 'count' => 178],
                ['value' => 'LandCruiser', 'count' => 423],
                ['value' => 'RAV4', 'count' => 312],
                ['value' => 'Yaris', 'count' => 145],
            ],
            default => [
                ['value' => 'Model A', 'count' => 100],
                ['value' => 'Model B', 'count' => 50],
                ['value' => 'Model C', 'count' => 25],
            ],
        };

        return [
            'success' => true,
            'model' => $models,
        ];
    }
}
