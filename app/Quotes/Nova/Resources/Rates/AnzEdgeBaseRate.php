<?php

declare(strict_types=1);

namespace App\Quotes\Nova\Resources\Rates;

use App\Quotes\Models\Rates as Models;
use App\Quotes\Nova\Resources\QuoteLenderResource;

class AnzEdgeBaseRate extends QuoteLenderResource
{
    /**
     * @var class-string<\App\Quotes\Models\Rates\AnzEdgeBaseRate>
     */
    public static $model = Models\AnzEdgeBaseRate::class;

    protected function readonlyFields(): array
    {
        return [
            'Category',
            'Type',
            'Condition',
            'Condition Value',
            'LTV Condition',
        ];
    }

    protected function rateFields(): array
    {
        return [
            'Base Rate',
        ];
    }
}
