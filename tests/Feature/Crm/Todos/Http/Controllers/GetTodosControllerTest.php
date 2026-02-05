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

it('returns todos for an application sorted newest first', function () {
    $older = Todo::forceCreate([
        'application_id' => $this->application->id,
        'text' => 'Older todo',
        'completed' => false,
        'created_by' => $this->user->id,
        'created_at' => now()->subMinutes(10),
        'updated_at' => now()->subMinutes(10),
    ]);

    $newer = Todo::forceCreate([
        'application_id' => $this->application->id,
        'text' => 'Newer todo',
        'completed' => true,
        'created_by' => $this->user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    actingAs($this->user)
        ->getJson(route('api.v2.applications.todos.index', [
            'application' => $this->application->guid,
        ]))
        ->assertOk()
        ->assertJsonCount(2)
        ->tap(fn ($response) => expect($response->json('0.id'))->toBe($newer->id)
            ->and($response->json('1.id'))->toBe($older->id)
        );
});

it('returns an empty array when no todos exist', function () {
    actingAs($this->user)
        ->getJson(route('api.v2.applications.todos.index', [
            'application' => $this->application->guid,
        ]))
        ->assertOk()
        ->assertJsonCount(0);
});

it('does not return soft deleted todos', function () {
    $todo = Todo::forceCreate([
        'application_id' => $this->application->id,
        'text' => 'Deleted todo',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    $todo->delete();

    actingAs($this->user)
        ->getJson(route('api.v2.applications.todos.index', [
            'application' => $this->application->guid,
        ]))
        ->assertOk()
        ->assertJsonCount(0);
});

it('returns the expected data structure', function () {
    Todo::forceCreate([
        'application_id' => $this->application->id,
        'text' => 'Test todo',
        'completed' => false,
        'created_by' => $this->user->id,
    ]);

    actingAs($this->user)
        ->getJson(route('api.v2.applications.todos.index', [
            'application' => $this->application->guid,
        ]))
        ->assertOk()
        ->assertJsonStructure([
            ['id', 'text', 'completed'],
        ]);
});
