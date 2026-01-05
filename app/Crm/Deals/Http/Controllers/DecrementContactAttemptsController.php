<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Lead;

final readonly class DecrementContactAttemptsController
{
    public function __invoke(
        Application $application,
    ) {
        if (filled($application->lead)) {
            Lead::where('id', $application->lead->id)
                ->where('contact_attempts', '>', 0)
                ->decrement('contact_attempts');
        }

        return response()->noContent();
    }
}
