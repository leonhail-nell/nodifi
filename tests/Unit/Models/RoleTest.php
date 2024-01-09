<?php

declare(strict_types=1);

use App\Role;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('identifies active roles', function () {
    $this->assertTrue(
        Role::active()->where('id', Role::factory()->active()->create()->id)->exists()
    );

    $this->assertTrue(
        Role::active()->where('id', Role::factory()->inactive()->create()->id)->doesntExist()
    );
});
