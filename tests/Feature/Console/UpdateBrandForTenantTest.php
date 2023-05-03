<?php

declare(strict_types=1);

namespace Tests\Feature\Console;

use App\Tenant;
use Tests\TenantedTestCase;

class UpdateBrandForTenantTest extends TenantedTestCase
{
    /** @test */
    public function it_updates_a_tenant()
    {
        $this
            ->artisan('tenants:update-brand onlineloans #000000 #bbbbbb #ffffff')
            ->expectsQuestion('For which tenant do you need to update the brand?', tenant()->id)
            ->assertExitCode(0);

        with(Tenant::query()->first(), function ($tenant) {
            $this->assertEquals('onlineloans', data_get($tenant, 'theme.logo'));
            $this->assertEquals('#000000', data_get($tenant, 'theme.primary_colour'));
            $this->assertEquals('#bbbbbb', data_get($tenant, 'theme.secondary_colour'));
            $this->assertEquals('#ffffff', data_get($tenant, 'theme.tertiary_colour'));
        });
    }

    /** @test */
    public function it_errors_when_invalid()
    {
        $this
            ->artisan('tenants:update-brand onlineloans #000000 #bbbbbb1 #ffffff')
            ->expectsQuestion('For which tenant do you need to update the brand?', tenant()->id)
            ->assertExitCode(1);

        with(tenant(), function ($tenant) {
            $this->assertEquals(null, data_get($tenant, 'theme'));
        });
    }
}
