<?php

namespace App\JsonApi\V1\Lenders;

use App\JsonApi\V1\BaseAdapter;
use Illuminate\Support\Collection;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'lenders';

    // RELATIONSHIPS

    protected function lenderQuoteAlgorithms()
    {
        return $this->hasMany();
    }

    protected function lenderSubmissions()
    {
        return $this->hasMany();
    }

    protected function filter($query, Collection $filters): void
    {
        parent::filter($query, $filters);

        if ($supports = $filters->get('supports')) {
            $query->supportsAny(collect($supports)->map(fn (?string $flag) => rescue(
                fn () => constant("App\Enums\LenderFeature::{$flag}"), report: false)
            )->filter()->values()->all());
        }
    }
}
