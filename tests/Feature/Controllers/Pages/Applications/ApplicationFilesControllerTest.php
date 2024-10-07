<?php

declare(strict_types=1);

use App\Box\Box;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Queue;
use Inertia\Testing\AssertableInertia;
use Mockery\MockInterface;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications');

it('displays inertia page', function () {
    Queue::fake();

    $application = Application::factory()
        ->withBox()
        ->create();

    $this->mock(
        Box::class,
        fn (MockInterface $mock) => $mock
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
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', true)
                ->where('boxFolder', (string) $application->box->folder)
                ->whereNot('boxToken', '')
        );

    Queue::assertNotPushed(CreateFoldersForApplication::class);
});

it('creates folders if they havent been created', function () {
    Queue::fake();

    $application = Application::factory()->create();

    $this->mock(
        Box::class,
        fn (MockInterface $mock) => $mock
            ->shouldNotReceive('scopedToken')
    );

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.files', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', false)
                ->where('boxFolder', '')
                ->where('boxToken', '')
        );

    Queue::assertPushed(CreateFoldersForApplication::class);
});

it('requests all permissions for lender target', function () {
    Queue::fake();

    $application = Application::factory()
        ->targetLender()
        ->withBox()
        ->create();

    $this->mock(
        Box::class,
        fn (MockInterface $mock) => $mock
            ->shouldReceive('scopedToken')
            ->once()
            ->withArgs([$application->box->folder, [
                BoxScope::BaseExplorer,
                BoxScope::ItemDownload,
                BoxScope::ItemUpload,
                BoxScope::ItemDelete,
                BoxScope::ItemRename,
            ]])
            ->andReturn('i-am-a-token')
    );

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.files', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', true)
                ->where('boxFolder', (string) $application->box->folder)
                ->whereNot('boxToken', '')
        );
});

it('requests all permissions for assister target', function () {
    Queue::fake();

    $application = Application::factory()
        ->targetAssister()
        ->withBox()
        ->create();

    $this->mock(
        Box::class,
        fn (MockInterface $mock) => $mock
            ->shouldReceive('scopedToken')
            ->once()
            ->withArgs([$application->box->folder, [
                BoxScope::BaseExplorer,
                BoxScope::ItemDownload,
                BoxScope::ItemUpload,
                BoxScope::ItemDelete,
                BoxScope::ItemRename,
            ]])
            ->andReturn('i-am-a-token')
    );

    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.files', [
            'application' => $application->guid,
        ]))
        ->assertOk()
        ->assertInertia(
            fn (AssertableInertia $page) => $page
                ->component('Applications/ApplicationFilesPage')
                ->has('application')
                ->where('application.guid', (string) $application->guid)
                ->where('boxReady', true)
                ->where('boxFolder', (string) $application->box->folder)
                ->whereNot('boxToken', '')
        );
});

it('returns not found', function () {
    $this
        ->actingAs($this->resolveActor('admin'))
        ->get(route('inertia.applications.files', [
            'application' => 'not-an-app',
        ]))
        ->assertNotFound();
});

it('returns forbidden', function () {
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
});
