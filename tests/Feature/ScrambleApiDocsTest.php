<?php

declare(strict_types=1);

use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

it('should allow the user to access the public api docs successfully', function (): void {
    getJson('docs/api')
        ->assertStatus(200);
});
