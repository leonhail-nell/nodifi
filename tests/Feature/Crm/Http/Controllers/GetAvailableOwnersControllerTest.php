<?php

declare(strict_types=1);

use App\Models\Application\Group;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->brokerGroup = Group::factory()
        ->newcrm()
        ->create();

    $this->broker = $this->resolveActor('group_app_manager');

    $this->broker->groups()->attach($this->brokerGroup);
    $this->broker->defaultGroup()->associate($this->brokerGroup);
    $this->broker->save();
});

it('authenticates the endpoint', function () {
    getJson(route('api.v2.users.available-owners'))
        ->assertUnauthorized();
});

it('rejects users without newcrm access', function () {
    $nonCrmGroup = Group::factory()
        ->mycrm()
        ->create();

    $user = User::factory()->create();
    $user->groups()->attach($nonCrmGroup);
    $user->defaultGroup()->associate($nonCrmGroup);
    $user->save();

    actingAs($user);

    getJson(route('api.v2.users.available-owners'))
        ->assertForbidden();
});

it('returns accessible users within the broker group', function () {
    actingAs($this->broker);

    $otherUser = User::factory()->active()->create([
        'first_name' => 'Jane',
        'last_name' => 'Doe',
        'username' => 'jane.doe',
        'email' => 'jane.doe@nodifi.test',
    ]);
    $otherUser->groups()->attach($this->brokerGroup);
    $otherUser->defaultGroup()->associate($this->brokerGroup);
    $otherUser->userSetting->update(['b2b' => 1]);
    $otherUser->save();

    getJson(route('api.v2.users.available-owners'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data.0', fn (AssertableJson $json) => $json
                ->has('id')
                ->where('firstName', 'Jane')
                ->where('lastName', 'Doe')
                ->where('username', 'jane.doe')
                ->where('email', 'jane.doe@nodifi.test')
                ->where('name', 'Jane Doe')
            )
            ->etc()
        );
});

it('does not return users from a different group', function () {
    actingAs($this->broker);

    $otherGroup = Group::factory()
        ->newcrm()
        ->create();

    $otherUser = User::factory()->create();
    $otherUser->groups()->attach($otherGroup);
    $otherUser->defaultGroup()->associate($otherGroup);
    $otherUser->save();

    getJson(route('api.v2.users.available-owners'))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data')
            ->where('data', fn ($data) => collect($data)->pluck('id')->doesntContain($otherUser->id))
            ->etc()
        );
});

it('can filter available owners by name', function () {
    actingAs($this->broker);

    getJson(route('api.v2.users.available-owners', [
        'filter' => 'testing.user',
    ]))
        ->assertOk()
        ->assertJson(fn (AssertableJson $json) => $json
            ->has('data')
            ->etc()
        );
});
