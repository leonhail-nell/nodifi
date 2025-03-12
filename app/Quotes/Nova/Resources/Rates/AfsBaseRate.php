<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AfsBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AfsBaseRate>
     */
    public static $model = Models\AfsBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Age',
            'Column',
            'NAF',
            'Chart Type',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
