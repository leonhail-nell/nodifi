<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers\Pages\Applications;

use App\Box\Box;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

/**
 * @group Applications
 */
class ApplicationFilesControllerTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_displays_inertia_page(): void
    {
        Queue::fake();

        $application = Application::factory()
            ->withBox()
            ->create();

        $this->mock(Box::class, fn (MockInterface $mock) => $mock
            ->shouldReceive('scopedToken')
            ->once()
            ->andReturn('i-am-a-token')
        );

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.files', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', true)
                ->where('boxFolder', (string) $application->box->folder)
                ->whereNot('boxToken', '')
            );

        Queue::assertNotPushed(CreateFoldersForApplication::class);
    }

    /**
     * @test
     */
    public function it_creates_folders_if_they_havent_been_created(): void
    {
        Queue::fake();

        $application = Application::factory()->create();

        $this->mock(Box::class, fn (MockInterface $mock) => $mock
            ->shouldNotReceive('scopedToken')
        );

        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.files', [
                'application' => $application->guid,
            ]))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', false)
                ->where('boxFolder', '')
                ->where('boxToken', '')
            );

        Queue::assertPushed(CreateFoldersForApplication::class);
    }

    /**
     * @test
     */
    public function it_returns_not_found(): void
    {
        $this
            ->actingAs($this->resolveActor('admin'))
            ->get(route('inertia.applications.files', [
                'application' => 'not-an-app',
            ]))
            ->assertNotFound();
    }

    /**
     * @test
     */
    public function it_returns_forbidden(): void
    {
        $application = Application::factory()
            ->withBox()
            ->withOwner()
            ->create();

        $this
            ->actingAs($this->resolveActor('user'))
            ->get(route('inertia.applications.files', [
                'application' => $application->guid,
            ]))
            ->assertForbidden();
    }
}
