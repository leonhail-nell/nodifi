<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class WisrAutoBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\WisrAutoBaseRate>
     */
    public static $model = Models\WisrAutoBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Comprehensive',
            'Credit Score',
            'Age',
            'Max Lend',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
