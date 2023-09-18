<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Models\Application\Application;
use Inertia\Testing\AssertableInertia;
use Tests\TenantedTestCase;

class NotesApplicationControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_can_render_the_notes_page()
    {
        $application = Application::factory()->consumerJoint()->create();

        $this->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.notes', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/NotesPage')
                ->has('application')
                ->where('application.id', $application->id)
            );
    }

    /**
     * @test
     */
    public function is_can_update_notes_on_an_application()
    {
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
    }

    /**
     * @test
     */
    public function it_fails_when_creating_notes_on_an_application_without_permissions()
    {
        $application = Application::factory()->consumerJoint()->create();

        $this->actingAs($this->resolveActor('user'))
            ->put(route('inertia.applications.notes.update', [
                'application' => $application->guid,
            ]), [
                'notes' => 'This is a test note.',
            ])
            ->assertForbidden();
    }

}
