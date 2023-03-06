<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Stancl\Tenancy\Events\TenancyInitialized;

class InitialiseTenantRootUrl implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(TenancyInitialized $event)
    {
        // If we are running tests, switching between tenants can lead to incorrect behaviour
        // as initialising tenancy then making HTTP requests doesn't update the base url in
        // use. Forcing the root URL ensures that test requests go to the correct tenant.
        if (! App::runningUnitTests()) {
            return;
        }

        /** @psalm-suppress NoInterfaceProperties */
        if ($domain = $event->tenancy->tenant->domains->first()?->domain) {
            App::make('url')->forceRootUrl("https://{$domain}");
        }
    }
}
