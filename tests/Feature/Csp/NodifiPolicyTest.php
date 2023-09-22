<?php

declare(strict_types=1);

namespace Tests\Feature\Csp;

use Tests\TenantedTestCase;

class NodifiPolicyTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_applies_correct_csp_header_to_route(): void
    {
        config(['csp.frame_ancestors_sources' => [
            'example.test',
            'another-example.com',
        ]]);

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.home'))
            ->assertHeader('Content-Security-Policy', 'frame-ancestors example.test another-example.com');
    }
}
