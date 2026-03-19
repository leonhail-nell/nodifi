<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Nova\Filters\AssetTypeFilter;
use App\Nova\Filters\BooleanColumnFilter;
use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;
use Laravel\Nova\Http\Requests\NovaRequest;

class LibertyBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\LibertyBaseRate>
     */
    public static $model = Models\LibertyBaseRate::class;

    public function filters(NovaRequest $request): array
    {
        return [
            new BooleanColumnFilter('asset_broker', 'Asset Broker'),
            new AssetTypeFilter(),
        ];
    }

    protected function readonlyFields(): array
    {
        return [
            'Asset Broker',
            'Asset Type',
            'Category',
            'Row',
            'Risk Grade',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
