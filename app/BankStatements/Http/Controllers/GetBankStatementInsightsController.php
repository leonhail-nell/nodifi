<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Actions\CollectInsights;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class GetBankStatementInsightsController
{
    public function __invoke(
        Application $application,
        CollectInsights $collectInsights,
    ): Collection {
        return $collectInsights->forApplication($application);
    }
}
