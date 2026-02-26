<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class FacetsGenericResponse extends AutograbResponse
{
    protected int $priority = 50;

    public function shouldHandle(): bool
    {
        return $this->isFacetsRequest();
    }

    public function data(): array
    {
        $facet = $this->getQueryParam('facet') ?? 'unknown';

        return [
            'success' => true,
            $facet => [
                ['value' => 'Option A', 'count' => 10],
                ['value' => 'Option B', 'count' => 5],
                ['value' => 'Option C', 'count' => 3],
            ],
        ];
    }
}
