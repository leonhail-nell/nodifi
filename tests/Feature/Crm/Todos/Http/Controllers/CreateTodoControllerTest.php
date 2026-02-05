<?php

declare(strict_types=1);

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Todo;
use App\User;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;

uses(TenantedTestCase::class);

beforeEach(function () {
    $brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->user = User::factory()
        ->newcrm()
        ->create();

    $this->user->groups()->attach($brokerGroup);
    $this->user->defaultGroup()->associate($brokerGroup);
    $this->user->save();

    $this->application = Application::factory()
        ->for($brokerGroup, 'group')
        ->for($this->user, 'owner')
        ->create();
});

it('creates a todo for an application', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.applications.todos.store', [
            'application' => $this->application->guid,
        ]), [
            'text' => 'New task to complete',
        ])
        ->assertCreated()
        ->tap(fn ($response) => expect($response->json())
            ->text->toBe('New task to complete')
            ->completed->toBeFalse()
        );

    $todo = Todo::where('application_id', $this->application->id)->first();

    expect($todo)
        ->not->toBeNull()
        ->text->toBe('New task to complete')
        ->completed->toBeFalse()
        ->created_by->toBe($this->user->id);
});

it('validates text is required', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.applications.todos.store', [
            'application' => $this->application->guid,
        ]), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['text']);
});

it('validates text max length', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.applications.todos.store', [
            'application' => $this->application->guid,
        ]), [
            'text' => str_repeat('a', 1001),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['text']);
});

it('accepts text at exactly 1000 characters', function () {
    actingAs($this->user)
        ->postJson(route('api.v2.applications.todos.store', [
            'application' => $this->application->guid,
        ]), [
            'text' => str_repeat('a', 1000),
        ])
        ->assertCreated();

    expect(Todo::where('application_id', $this->application->id)->count())->toBe(1);
});
