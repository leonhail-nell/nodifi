<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class WisrPlBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\WisrPlBaseRate>
     */
    public static $model = Models\WisrPlBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Comprehensive',
            'Credit Score',
            'Term',
            'NAF Fee',
            'Max NAF',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Rate',
        ];
    }
}
