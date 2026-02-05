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

it('toggles a todo to completed', function () {
    $todo = Todo::create([
        'application_id' => $this->application->id,
        'text' => 'Toggle me',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.applications.todos.update', [
            'application' => $this->application->guid,
            'todo' => $todo->id,
        ]), [
            'completed' => true,
        ])
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->completed->toBeTrue()
        );

    expect($todo->refresh()->completed)->toBeTrue();
});

it('toggles a todo to incomplete', function () {
    $todo = Todo::create([
        'application_id' => $this->application->id,
        'text' => 'Toggle me back',
        'completed' => true,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.applications.todos.update', [
            'application' => $this->application->guid,
            'todo' => $todo->id,
        ]), [
            'completed' => false,
        ])
        ->assertOk()
        ->tap(fn ($response) => expect($response->json())
            ->completed->toBeFalse()
        );

    expect($todo->refresh()->completed)->toBeFalse();
});

it('validates completed is required', function () {
    $todo = Todo::create([
        'application_id' => $this->application->id,
        'text' => 'Test todo',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.applications.todos.update', [
            'application' => $this->application->guid,
            'todo' => $todo->id,
        ]), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['completed']);
});

it('validates completed must be a boolean', function () {
    $todo = Todo::create([
        'application_id' => $this->application->id,
        'text' => 'Test todo',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->patchJson(route('api.v2.applications.todos.update', [
            'application' => $this->application->guid,
            'todo' => $todo->id,
        ]), [
            'completed' => 'not-a-boolean',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['completed']);
});
