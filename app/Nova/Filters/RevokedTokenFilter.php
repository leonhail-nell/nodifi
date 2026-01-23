<?php

declare(strict_types=1);

namespace App\Nova\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Filters\BooleanFilter;
use Laravel\Nova\Http\Requests\NovaRequest;

class RevokedTokenFilter extends BooleanFilter
{
    /**
     * Apply the filter to the given query.
     */
    public function apply(NovaRequest $request, $query, mixed $value): Builder
    {
        if ($value['include_revoked'] ?? false) {
            return $query;
        }

        return $query->where('revoked', false);
    }

    /**
     * Single toggle option.
     */
    public function options(NovaRequest $request)
    {
        return [
            'Include Revoked Tokens' => 'include_revoked',
        ];
    }

    /**
     * Default state (OFF).
     */
    public function default()
    {
        return [
            'include_revoked' => false,
        ];
    }
}
