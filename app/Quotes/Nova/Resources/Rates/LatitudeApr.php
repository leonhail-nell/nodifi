<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class LatitudeApr extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\LatitudeApr>
     */
    public static $model = Models\LatitudeApr::class;

    protected function readonlyFields(): array
    {
        return [
            'Type',
            'Term',
            'Asset Type',
            'Commission',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
