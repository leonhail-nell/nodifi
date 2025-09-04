<?php

declare(strict_types=1);

namespace App\Nova\Filters;

use App\Quotes\Enums\BrokerType;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Filters\Filter;
use Laravel\Nova\Http\Requests\NovaRequest;

class BrokerTypeFilter extends Filter
{
    /**
     * The filter's component.
     *
     * @var string
     */
    public $component = 'select-filter';

    /**
     * Apply the filter to the given query.
     */
    public function apply(NovaRequest $request, $query, mixed $value): Builder
    {
        return $query->where('broker_type', $value);
    }

    /**
     * Get the filter's available options.
     *
     * @return array<int, BrokerType>
     */
    public function options(NovaRequest $request): array
    {
        return BrokerType::cases();
    }
}
