<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Nova\Filters\BooleanColumnFilter;
use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;
use Laravel\Nova\Http\Requests\NovaRequest;

class MoneyTechCommercialBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\MoneyTechCommercialBaseRate>
     */
    public static $model = Models\MoneyTechCommercialBaseRate::class;

    public function filters(NovaRequest $request): array
    {
        return [
            new BooleanColumnFilter('has_property', 'Has Property'),
        ];
    }

    protected function readonlyFields(): array
    {
        return [
            'Asset Type',
            'Has Property',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
