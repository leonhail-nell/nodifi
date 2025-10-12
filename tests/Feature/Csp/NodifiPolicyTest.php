<?php

declare(strict_types=1);

namespace Tests\Feature\Csp;

use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('applies correct csp header to route', function () {
    config(['csp.frame_ancestors_sources' => [
        'example.test',
        'another-example.com',
    ]]);

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get('http://nodifi-portal.test/home')
        ->assertHeader('Content-Security-Policy', 'frame-ancestors example.test another-example.com');
});
