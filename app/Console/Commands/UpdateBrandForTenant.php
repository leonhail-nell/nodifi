<?php

namespace App\Console\Commands;

use App\Console\Commands\Concerns\InteractsWithTenants;
use App\Tenant;
use Illuminate\Console\Command;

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

    public function handle()
    {
        if (! $this->validate()) {
            return 1;
        }

        $this->tenant = $this->askForTenant('For which tenant do you need to update the brand?');
        $this->tenant->update([
            'theme' => [
                'logo' => $this->argument('logo'),
                'primary_colour' => $this->argument('primary'),
                'secondary_colour' => $this->argument('secondary'),
                'tertiary_colour' => $this->argument('tertiary'),
            ],
        ]);

        $this->info('Successfully updated brand.');

        return 0;
    }

    private function validate(): bool
    {
        if (
            ! $this->validHex($this->argument('primary'))
            || ! $this->validHex($this->argument('secondary'))
            || ! $this->validHex($this->argument('tertiary'))
        ) {
            $this->error('primary, secondary, and tertiary colours must be valid hex codes.');

            return false;
        }

        return true;
    }

    private function validHex(string $code): bool
    {
        return boolval(preg_match('/^#(\d|[a-f]|[A-F]){6}$/', $code));
    }
}
