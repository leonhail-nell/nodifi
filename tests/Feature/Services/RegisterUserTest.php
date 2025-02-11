<?php

declare(strict_types=1);

use App\Events\Services\TriggeredService;
use App\Events\User\Registered;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AuthenticatesApiUsers;
use Tests\Concerns\MocksSnowflakes;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    AuthenticatesApiUsers::class,
    MocksSnowflakes::class,
)->group('Services');

it('can register a new user', function () {
    $this->setSnowflakeWorkerId(31);

    $this->travelTo('2023-11-27 10:11:00');

    Event::fake([TriggeredService::class, Registered::class]);

    // We know what the next generated snowflake ID will be
    $username = 'hoity.otoity.853939574538498049';

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Hoity',
                'last-name' => "O'Toity",
                'email' => 'hoity.otoity@nodifi.com.au',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertCreated()
        ->assertJsonStructure([
            'message',
            'data' => [
                'user-id',
                'user-username',
            ],
        ])
        ->assertJsonMissing(['password']);

    /** @var \App\User */
    $user = User::with('groups', 'roles', 'userSetting')->firstWhere('username', $username);

    expect($user)->toBeInstanceOf(User::class);
    expect($user->groups->isEmpty())->toBeTrue();
    expect($user->hasRole('registered'))->toBeTrue();
    expect($user->userSetting->where([
        'bid' => 0,
        'b2b' => 0,
    ])->exists())->toBeTrue();

    expect(Auth::guard('web')->attempt([
        'username' => $username,
        'password' => 'Secret123!',
    ]))->toBeTrue();

    Event::assertDispatched(
        TriggeredService::class, fn (TriggeredService $e) => $e->eventName === 'run.registerUser'
    );

    Event::assertDispatched(Registered::class, function (Registered $e) {
        return $e->eventName === 'users.registered'
            && $e->user instanceof User;
    });
});

it('requires first name to register a user', function () {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'last-name' => 'Prince',
                'email' => 'prince.nofirstname@purple.com',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('first-name');

    Event::assertNotDispatched(TriggeredService::class);
});

it('requires last name to register a user', function () {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Michael',
                'email' => 'michael@nolastname.com',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('last-name');

    Event::assertNotDispatched(TriggeredService::class);
});

it('requires an email to register a user', function () {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Dave',
                'last-name' => 'Longbottom',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('email');

    Event::assertNotDispatched(TriggeredService::class);
});

it('requires a valid email to register a user', function () {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Dave',
                'last-name' => 'Longbottom',
                'email' => 'dave.longbottom',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('email');

    Event::assertNotDispatched(TriggeredService::class);
});

it('requires a unique email to register a user', function () {
    Event::fake(TriggeredService::class);

    User::factory()->active()->create([
        'email' => 'dave.longbottom@nodifi.com.au',
    ]);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Dave',
                'last-name' => 'Longbottom',
                'email' => 'dave.longbottom@nodifi.com.au',
                'password' => 'Secret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('email');

    Event::assertNotDispatched(TriggeredService::class);
});

it('can reuse an email address if the account is inactive', function () {
    Event::fake(TriggeredService::class);

    User::factory()->inactive()->create([
        'email' => 'dave.longbottom@nodifi.com.au',
    ]);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Dave',
                'last-name' => 'Longbottom',
                'email' => 'dave.longbottom@nodifi.com.au',
                'password' => 'Seceret123!',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertCreated();

    Event::assertDispatched(TriggeredService::class, function (TriggeredService $event) {
        return $event->eventName === 'run.registerUser';
    });
});

it('requires a password to register a user', function () {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Michael',
                'last-name' => 'Dyrynda',
                'email' => 'michael.dyrynda@nodifi.com.au',
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors('password');

    Event::assertNotDispatched(TriggeredService::class);
});

it('validates password complexity to register a user', function (string $password, string $error) {
    Event::fake(TriggeredService::class);

    $this
        ->post(route('run-service', 'register-user'), [
            'data' => [
                'first-name' => 'Michael',
                'last-name' => 'Dyrynda',
                'email' => 'michael.dyrynda@nodifi.com.au',
                'password' => $password,
            ],
        ], $this->authenticateAs($this->resolveActor('admin')))
        ->assertJsonValidationErrors(['password' => $error]);

    Event::assertNotDispatched(TriggeredService::class);
})->with('invalidPasswordProvider');

dataset('invalidPasswordProvider', function () {
    return [
        'too short' => ['secrets', 'The password field must be at least 8 characters.'],
        'lowercase' => ['lowercase', 'The password field must contain at least one uppercase and one lowercase letter.'],
        'uppercase' => ['uppercase', 'The password field must contain at least one uppercase and one lowercase letter.'],
        'number' => ['Secrets!', 'The password field must contain at least one number.'],
        'symbol' => ['Secret123', 'The password field must contain at least one symbol.'],
    ];
});
