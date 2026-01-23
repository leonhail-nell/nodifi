<?php

declare(strict_types=1);

namespace App\Nova\Filters;

use Carbon\Carbon;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Filters\BooleanFilter;
use Laravel\Nova\Http\Requests\NovaRequest;

class ExpiredTokenFilter extends BooleanFilter
{
    /**
     * Apply the filter to the given query.
     */
    public function apply(NovaRequest $request, $query, mixed $value): Builder
    {
        if ($value['include_expired'] ?? false) {
            return $query;
        }

        return $query->where('expires_at', '>', Carbon::now());
    }

    /**
     * Single toggle option.
     */
    public function options(NovaRequest $request)
    {
        return [
            'Include Expired Tokens' => 'include_expired',
        ];
    }

    /**
     * Default state (OFF).
     */
    public function default()
    {
        return [
            'include_expired' => false,
        ];
    }
}
