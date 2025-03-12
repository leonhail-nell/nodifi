<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class FinanceOneBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\FinanceOneBaseRate>
     */
    public static $model = Models\FinanceOneBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
