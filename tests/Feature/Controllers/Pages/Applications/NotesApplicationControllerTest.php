<?php

declare(strict_types=1);

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('can render the notes page', function () {
    $application = Application::factory()->consumerJoint()->create();

    $this->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.notes', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/NotesPage')
                ->has('application')
                ->has('application.people')
                ->where('application.id', $application->id)
        );
});

test('is can update notes on an application', function () {
    $application = Application::factory()->consumerJoint()->create([
        'notes' => 'This is a test note.',
    ]);

    $this->actingAs($this->resolveActor('admin'))
        ->put(route('inertia.applications.notes.update', [
            'application' => $application->guid,
        ]), [
            'notes' => 'This is a test note.',
        ])
        ->assertRedirect()
        ->assertSessionHas('notification');

    $this->assertDatabaseHas('applications', [
        'id' => $application->id,
        'notes' => 'This is a test note.',
    ]);
});

it('fails when creating notes on an application without permissions', function () {
    $application = Application::factory()->consumerJoint()->create();

    $this->actingAs($this->resolveActor('user'))
        ->put(route('inertia.applications.notes.update', [
            'application' => $application->guid,
        ]), [
            'notes' => 'This is a test note.',
        ])
        ->assertForbidden();
});
