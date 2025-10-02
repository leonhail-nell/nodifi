<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Tools');

it('renders the page', function () {
    $application = Application::factory()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.sms-widget', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('SmsWidgetPage')
            ->has('nodifiCloudAccessToken')
        );
});
