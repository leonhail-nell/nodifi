<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class FacetsBadgesResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isFacetsRequest()
            && $this->getQueryParam('facet') === 'badge';
    }

    public function data(): array
    {
        return [
            'success' => true,
            'badge' => [
                ['value' => 'Ascent Sport', 'count' => 12],
                ['value' => 'GX', 'count' => 8],
                ['value' => 'GXL', 'count' => 15],
                ['value' => 'SX', 'count' => 10],
                ['value' => 'SR', 'count' => 6],
                ['value' => 'SR5', 'count' => 22],
                ['value' => 'ZR', 'count' => 9],
            ],
        ];
    }
}
