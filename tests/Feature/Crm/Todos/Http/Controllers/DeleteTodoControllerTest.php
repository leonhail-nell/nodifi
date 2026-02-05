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

it('soft deletes a todo', function () {
    $todo = Todo::create([
        'application_id' => $this->application->id,
        'text' => 'Delete me',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->deleteJson(route('api.v2.applications.todos.destroy', [
            'application' => $this->application->guid,
            'todo' => $todo->id,
        ]))
        ->assertNoContent();

    expect(Todo::find($todo->id))->toBeNull();
    expect(Todo::withTrashed()->find($todo->id))->not->toBeNull();
});

it('returns 404 for a non-existent todo', function () {
    actingAs($this->user)
        ->deleteJson(route('api.v2.applications.todos.destroy', [
            'application' => $this->application->guid,
            'todo' => '999999999999999999',
        ]))
        ->assertNotFound();
});
