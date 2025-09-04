<?php

declare(strict_types=1);

namespace App\Nova\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Filters\BooleanFilter;
use Laravel\Nova\Http\Requests\NovaRequest;

class HasPropertyFilter extends BooleanFilter
{
    /**
     * Apply the filter to the given query.
     */
    public function apply(NovaRequest $request, $query, mixed $value): Builder
    {
        return match (true) {
            $value['yes'] && $value['no'] => $query,
            $value['yes'] => $query->where('has_property', true),
            $value['no'] => $query->where('has_property', false),
            default => $query,
        };
    }

    /**
     * Get the filter's available options.
     *
     * @return array<string, string>
     */
    public function options(NovaRequest $request): array
    {
        return [
            'Yes' => 'yes',
            'No' => 'no',
        ];
    }
}
