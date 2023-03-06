<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Nodifi\Encryption\Encrypter;
use App\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class SetSalesforceSecret extends Command
{
    use InteractsWithTenants;

    protected $signature = 'tenants:set-salesforce-secret';

    protected $description = "Set or update the tenant's SalesForce signing secret, used for the SalesForce Canvas app.";

    public function handle()
    {
        $tenant = $this->askForTenant('Which tenant are you setting the SalesForce signing secret for?');

        $organisation = $this->ask('What is the organisation ID?');
        $secret = $this->secret('What is the signing secret?');

        $tenant->run(fn (Tenant $tenant) => $tenant->update([
            'salesforce' => [
                'canvas' => [
                    'secret' => [
                        $organisation => App::make(Encrypter::class)->encrypt($secret),
                    ],
                ],
            ],
        ]));

        $this->comment("Successfully set signing secret for tenant `{$tenant->name}`!");

        return 0;
    }
}
