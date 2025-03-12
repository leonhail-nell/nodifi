<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class LatitudeBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\LatitudeBaseRate>
     */
    public static $model = Models\LatitudeBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Type',
            'Tier',
            'Credit Score',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
