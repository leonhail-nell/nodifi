<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Models\Application\Application;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('SupportingDocuments');

it('can load the document upload endpoint', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->consumerIndividual()->create();

    $this
        ->getJson(route('applications.supporting-documents', $application))
        ->assertOk();
});

it('cannot load document upload for an application that is inaccessible', function () {
    Passport::actingAs($this->resolveActor('user'));

    $application = Application::factory()->consumerIndividual()->owned()->create();

    $this
        ->getJson(route('applications.supporting-documents', $application))
        ->assertForbidden();
});
