<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class FacetsMakesResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isFacetsRequest()
            && $this->getQueryParam('facet') === 'make';
    }

    public function data(): array
    {
        return [
            'success' => true,
            'make' => [
                ['value' => 'Abarth', 'count' => 47],
                ['value' => 'Acura', 'count' => 1],
                ['value' => 'Alfa Romeo', 'count' => 713],
                ['value' => 'AM General', 'count' => 2],
                ['value' => 'Aston Martin', 'count' => 169],
                ['value' => 'Audi', 'count' => 1842],
                ['value' => 'BMW', 'count' => 2156],
                ['value' => 'Ford', 'count' => 3241],
                ['value' => 'Holden', 'count' => 2847],
                ['value' => 'Honda', 'count' => 1523],
                ['value' => 'Hyundai', 'count' => 1876],
                ['value' => 'Kia', 'count' => 1234],
                ['value' => 'Mazda', 'count' => 1567],
                ['value' => 'Mercedes-Benz', 'count' => 2345],
                ['value' => 'Mitsubishi', 'count' => 1123],
                ['value' => 'Nissan', 'count' => 1678],
                ['value' => 'Subaru', 'count' => 897],
                ['value' => 'Suzuki', 'count' => 654],
                ['value' => 'Toyota', 'count' => 4521],
                ['value' => 'Volkswagen', 'count' => 1432],
            ],
        ];
    }
}
