<?php

declare(strict_types=1);

namespace App\Nova\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Filters\BooleanFilter;
use Laravel\Nova\Http\Requests\NovaRequest;

class BooleanColumnFilter extends BooleanFilter
{
    protected string $column;

    protected string $labelName;

    public function __construct(string $column, string $labelName = '')
    {
        $this->column = $column;
        $this->labelName = $labelName ?: ucfirst(str_replace('_', ' ', $column));
    }

    /**
     * Apply the filter to the query.
     */
    public function apply(NovaRequest $request, $query, mixed $value): Builder
    {
        return match (true) {
            ($value['yes'] ?? false) && ($value['no'] ?? false) => $query,
            $value['yes'] ?? false => $query->where($this->column, true),
            $value['no'] ?? false => $query->where($this->column, false),
            default => $query,
        };
    }

    /**
     * Get the filter options.
     */
    public function options(NovaRequest $request): array
    {
        return [
            'Yes' => 'yes',
            'No' => 'no',
        ];
    }

    public function name(): string
    {
        return $this->labelName;
    }
}
