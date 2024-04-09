<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Calculators');

it('renders the page', function () {
    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.property-development-funding-worksheet'))
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('PropertyDevelopmentFundingWorksheetPage')
            ->has('nodifiCloudAccessToken')
        );
});
