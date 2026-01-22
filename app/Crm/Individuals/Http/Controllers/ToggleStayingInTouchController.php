<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Models\Crm\Individual;

final readonly class ToggleStayingInTouchController
{
    public function __invoke(Individual $individual)
    {
        $individual->toggleStayingInTouch();

        return response()->noContent();
    }
}
