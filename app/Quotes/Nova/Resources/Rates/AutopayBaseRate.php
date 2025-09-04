<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Nova\Filters\BrokerTypeFilter;
use App\Nova\Filters\HasPropertyFilter;
use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;
use Laravel\Nova\Http\Requests\NovaRequest;

class AutopayBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AutopayBaseRate>
     */
    public static $model = Models\AutopayBaseRate::class;

    public function filters(NovaRequest $request): array
    {
        return [
            new BrokerTypeFilter(),
            new HasPropertyFilter(),
        ];
    }

    protected function readonlyFields(): array
    {
        return [
            'Broker Type',
            'Has Property',
            'Credit Score',
            'Age',
            'LVR',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
