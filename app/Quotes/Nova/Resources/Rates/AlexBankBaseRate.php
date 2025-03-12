<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AlexBankBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AlexBankBaseRate>
     */
    public static $model = Models\AlexBankBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Comprehensive Credit Score',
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
