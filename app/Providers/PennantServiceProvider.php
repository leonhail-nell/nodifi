<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Response;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

class PennantServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        EnsureFeaturesAreActive::whenInactive(fn () => new Response(status: 403));
    }
}
