<?php

declare(strict_types=1);

namespace App\Autograb\Gateways\Fake\Responses;

class FacetsYearsResponse extends AutograbResponse
{
    protected int $priority = 100;

    public function shouldHandle(): bool
    {
        return $this->isFacetsRequest()
            && $this->getQueryParam('facet') === 'year';
    }

    public function data(): array
    {
        $years = [];

        for ($year = 2026; $year >= 1990; $year--) {
            $years[] = ['value' => (string) $year, 'count' => rand(100, 5000)];
        }

        return [
            'success' => true,
            'year' => $years,
        ];
    }
}
