<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enablement\DirectIntegrations\LenderSpecifics\PepperConsumer;
use Illuminate\Support\ServiceProvider;

class DirectIntegrationsProvider extends ServiceProvider
{
    public const string LENDER_SPECIFICS_TAG = 'lender-specifics';

    public function register(): void
    {
        $this->app->tag([
            PepperConsumer::class,
        ], self::LENDER_SPECIFICS_TAG);
    }
}
