<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages;

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

/**
 * @group Tools
 */
class ServicingCalculatorControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_returns_the_correct_page_data(): void
    {
        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.servicing-calculator'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ServicingCalculatorPage')
                ->has('nodifiCloudAccessToken')
            );
    }
}
