<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AnzOtherWheelsBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AnzOtherWheelsBaseRate>
     */
    public static $model = Models\AnzOtherWheelsBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Amount Financed From',
            'Amount Financed To',
            'Age',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
