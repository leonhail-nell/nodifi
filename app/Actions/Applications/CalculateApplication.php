<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Events\Calculation\Calculate;
use App\Models\Application\Application;
use App\Nodifi\CalculationEngine;
use Illuminate\Support\Facades\Log;

final readonly class CalculateApplication
{
    public function __invoke(Application $application): Application
    {
        Log::info('Calculating application', ['application_id' => $application->id]);

        CalculationEngine::calculateValuesInApplication($application);

        $fresh = Application::with('calculation')->findOrFail($application->id);

        $calculation = $fresh->calculation;

        Calculate::dispatch($calculation, $fresh);

        Log::info('Application calculation complete', [
            'application_id' => $fresh->id,
            'calculation_id' => $calculation?->id,
        ]);

        return $fresh;
    }
}
