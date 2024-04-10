<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\User;
use Illuminate\Testing\TestResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class)
    ->group('User');

it('authenticates the endpoint', function () {
    getJson(route('api.v2.users.default-group'))->assertUnauthorized();
});

it('will not return the list of users if no default group', function () {
    $actor = $this->resolveActor('user');
    $actor->defaultGroup()->dissociate()->save();

    getJson(
        uri: route('api.v2.users.default-group'),
        headers: $this->authenticateAs($actor),
    )
        ->assertOk()
        ->tap(fn (TestResponse $response) => expect($response->json())->toBeEmpty());
});

it('returns list of active users that have same default group set', function () {
    $actor = $this->resolveActor('user');
    $group = tap(Group::factory()->create(), function ($group) use ($actor) {
        $actor->groups()->attach($group);
        $actor->defaultGroup()->associate($group)->save();
    });

    tap(User::factory()->active()->create(), function ($user) use ($group) {
        $user->groups()->attach($group);
        $user->defaultGroup()->associate($group)->save();
    });

    getJson(
        uri: route('api.v2.users.default-group'),
        headers: $this->authenticateAs($actor),
    )->assertOk()
        ->tap(function (TestResponse $response) use ($group) {
            expect($response->json())
                ->toHaveCount(2)
                ->{0}->{'defaultGroup'}->{'id'}->toBe($group->id)
                ->{1}->{'defaultGroup'}->{'id'}->toBe($group->id);
        });
});

it('does not return users that belongs to the same group but has different default group set', function () {
    $actor = $this->resolveActor('user');
    $group = tap(Group::factory()->create(), function ($group) use ($actor) {
        $actor->groups()->attach($group);
        $actor->defaultGroup()->associate($group)->save();
    });

    tap($user = User::factory()->active()->create(), function ($user) use ($group) {
        $user->groups()->attach($group);
    });

    getJson(
        uri: route('api.v2.users.default-group'),
        headers: $this->authenticateAs($actor),
    )
        ->assertOk()
        ->tap(function (TestResponse $response) use ($group) {
            expect($response->json())
                ->toHaveCount(1)
                ->{0}->{'defaultGroup'}->{'id'}->toBe($group->id);
        });
});
