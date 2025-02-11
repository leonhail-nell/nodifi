<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Tenant\UpdateBrandConfig;
use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Tenant;
use Illuminate\Console\Command;
use InvalidArgumentException;

class UpdateBrandForTenant extends Command
{
    use InteractsWithTenants;

    protected $signature = 'tenants:update-brand
        {logo : The brand\'s logo name.}
        {primary : The primary brand colour as a hex code.}
        {secondary : The secondary brand colour as a hex code}
        {tertiary : The teriary brand colour as a hex code.}';

    protected $description = 'Adds or updates the brand colours for the selected tenant.';

    protected Tenant $tenant;

    public function handle(UpdateBrandConfig $updateBrandConfig): int
    {
        $this->tenant = $this->askForTenant('For which tenant do you need to update the brand?');

        try {
            $updateBrandConfig->handle(
                $this->tenant,
                $this->argument('logo'),
                $this->argument('primary'),
                $this->argument('secondary'),
                $this->argument('tertiary'),
            );
        } catch (InvalidArgumentException $ex) {
            $this->error($ex->getMessage());

            return 1;
        }

        $this->info('Successfully updated brand.');

        return 0;
    }
}
