<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Insight;
use Illuminate\Http\Response;

final readonly class HideInsightController
{
    public function __invoke(
        Application $application,
        Insight $insight,
    ): Response {
        $insight->update([
            'is_hidden' => true,
        ]);

        return response()->noContent();
    }
}
