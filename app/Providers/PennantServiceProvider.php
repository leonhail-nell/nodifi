<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Response;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

class PennantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Feature::discover();

        EnsureFeaturesAreActive::whenInactive(fn () => new Response(status: 403));
    }
}
