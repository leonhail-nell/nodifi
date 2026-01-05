<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Cache;

final readonly class IncrementContactAttemptsController
{
    public function __invoke(
        Application $application,
    ) {
        Cache::lock(
            name: "applications.{$application->id}.lead.contact_attempts.update",
            seconds: 10
        )->get(fn () => $application
            ->leads()
            ->firstOrCreate()
            ->increment('contact_attempts')
        );

        return response()->noContent();
    }
}
