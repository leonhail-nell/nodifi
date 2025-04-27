<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AutopayBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AutopayBaseRate>
     */
    public static $model = Models\AutopayBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Loan Type',
            'Broker Type',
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
