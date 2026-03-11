<?php

declare(strict_types=1);

use App\Enums\Platform;
use App\Http\Controllers\Api\User\GetImpersonatableUsersController;
use App\Http\Controllers\Api\User\StartImpersonationController;
use App\Http\Controllers\Api\User\StopImpersonationController;
use App\Http\Middleware\HandleImpersonation;
use App\User;
use Illuminate\Support\Facades\Crypt;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

beforeEach(function () {
    config(['sanctum.stateful' => ['localhost']]);

    $this->actor = $this->resolveActor('user');
    $this->actor->userSetting()->update(['can_impersonate_users' => true]);
    $this->actor->update(['platform' => Platform::Nodifi->value]);
    $this->actor->refresh();
});

function encryptedImpersonationToken(int|string $impersonatorId, int|string $impersonatedUserId, ?int $createdAt = null): string
{
    return Crypt::encryptString(json_encode([
        'impersonator_id' => $impersonatorId,
        'impersonated_user_id' => $impersonatedUserId,
        'created_at' => $createdAt ?? time(),
    ]));
}

describe(StartImpersonationController::class, function () {
    it('starts impersonation for an authorised user', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonFragment(['message' => 'Impersonation started.']);
    });

    it('rejects impersonation when user lacks permission', function () {
        $this->actor->userSetting()->update(['can_impersonate_users' => false]);
        $this->actor->refresh();

        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });

    it('rejects impersonation of inactive user', function () {
        $targetUser = User::factory()->b2b()->create(['active' => 0]);

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user');
    });

    it('rejects impersonation of non-b2b user', function () {
        $targetUser = User::factory()->active()->b2c()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user');
    });

    it('rejects impersonation from non-Nodifi platform', function () {
        $this->actor->update(['platform' => Platform::IntroducerPortal->value]);
        $this->actor->refresh();

        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });

    it('rejects impersonation of admin users', function () {
        $targetUser = User::factory()->active()->b2b()->admin()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user');
    });

    it('rejects self-impersonation', function () {
        $this->actor->userSetting()->update(['b2b' => 1]);
        $this->actor->refresh();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $this->actor),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('user');
    });

    it('logs impersonation activity', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertOk();

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'impersonation',
            'description' => 'Started impersonating '.$targetUser->name,
            'causer_id' => $this->actor->id,
            'subject_id' => $targetUser->id,
        ]);
    });

    it('requires authentication', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->postJson(
                route('api.v2.users.impersonation.start', $targetUser),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnauthorized();
    });
});

describe(StopImpersonationController::class, function () {
    it('stops an active impersonation session', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => encryptedImpersonationToken($this->actor->id, $targetUser->id),
            ])
            ->postJson(
                route('api.v2.users.impersonation.stop'),
                headers: ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonFragment(['message' => 'Impersonation stopped.']);
    });

    it('returns an error when no impersonation is active', function () {
        $this
            ->actingAs($this->actor)
            ->postJson(
                route('api.v2.users.impersonation.stop'),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });

    it('returns an error when token has expired', function () {
        $targetUser = User::factory()->active()->b2b()->create();
        $expiredCreatedAt = time() - 14401; // 4 hours + 1 second ago

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => encryptedImpersonationToken($this->actor->id, $targetUser->id, $expiredCreatedAt),
            ])
            ->postJson(
                route('api.v2.users.impersonation.stop'),
                headers: ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });

    it('logs stop impersonation activity', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => encryptedImpersonationToken($this->actor->id, $targetUser->id),
            ])
            ->postJson(
                route('api.v2.users.impersonation.stop'),
                headers: ['referer' => 'localhost'],
            )
            ->assertOk();

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'impersonation',
            'description' => 'Stopped impersonating '.$targetUser->name,
            'causer_id' => $this->actor->id,
            'subject_id' => $targetUser->id,
        ]);
    });
});

describe(HandleImpersonation::class, function () {
    it('silently clears a tampered token', function () {
        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => 'not-a-valid-encrypted-string',
            ])
            ->getJson(
                route('api.v2.users.current-user'),
                ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonPath('impersonation', null);
    });

    it('silently clears an expired token and falls back to original user', function () {
        $targetUser = User::factory()->active()->b2b()->create();
        $expiredCreatedAt = time() - 14401;

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => encryptedImpersonationToken($this->actor->id, $targetUser->id, $expiredCreatedAt),
            ])
            ->getJson(
                route('api.v2.users.current-user'),
                ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonPath('impersonation', null)
            ->assertJsonPath('user.id', $this->actor->id);
    });

    it('clears token when impersonated user becomes an admin', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $token = encryptedImpersonationToken($this->actor->id, $targetUser->id);

        // Target user becomes an admin after token was created
        $targetUser->roles()->attach(['1-1', '5-1']);
        $targetUser->load('roles');

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => $token,
            ])
            ->getJson(
                route('api.v2.users.current-user'),
                ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonPath('impersonation', null)
            ->assertJsonPath('user.id', $this->actor->id);
    });

    it('clears token when impersonator loses permission', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        // Create a valid token, then revoke permission
        $token = encryptedImpersonationToken($this->actor->id, $targetUser->id);
        $this->actor->userSetting()->update(['can_impersonate_users' => false]);
        $this->actor->refresh();

        $this
            ->actingAs($this->actor)
            ->withSession([
                'impersonation_token' => $token,
            ])
            ->getJson(
                route('api.v2.users.current-user'),
                ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonPath('impersonation', null)
            ->assertJsonPath('user.id', $this->actor->id);
    });
});

describe(GetImpersonatableUsersController::class, function () {
    it('returns active b2b users grouped by default group', function () {
        $targetUser = User::factory()->active()->b2b()->create();

        $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertOk()
            ->assertJsonStructure([
                '*' => [
                    'groupId',
                    'groupName',
                    'users' => [
                        '*' => ['id', 'name', 'email'],
                    ],
                ],
            ]);
    });

    it('does not include inactive users', function () {
        $inactiveUser = User::factory()->b2b()->create(['active' => 0]);

        $response = $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertOk();

        $userIds = collect($response->json())
            ->flatMap(fn ($group) => collect($group['users'])->pluck('id'))
            ->all();

        expect($userIds)->not->toContain($inactiveUser->id);
    });

    it('does not include admin users', function () {
        $adminUser = User::factory()->active()->b2b()->admin()->create();

        $response = $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertOk();

        $userIds = collect($response->json())
            ->flatMap(fn ($group) => collect($group['users'])->pluck('id'))
            ->all();

        expect($userIds)->not->toContain($adminUser->id);
    });

    it('does not include non-b2b users', function () {
        $nonB2bUser = User::factory()->active()->b2c()->create();

        $response = $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertOk();

        $userIds = collect($response->json())
            ->flatMap(fn ($group) => collect($group['users'])->pluck('id'))
            ->all();

        expect($userIds)->not->toContain($nonB2bUser->id);
    });

    it('filters users by name', function () {
        $targetUser = User::factory()->active()->b2b()->create([
            'first_name' => 'UniqueTestName',
            'last_name' => 'Smith',
        ]);

        $response = $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users', ['filter' => 'UniqueTestName']),
                ['referer' => 'localhost'],
            )
            ->assertOk();

        $userIds = collect($response->json())
            ->flatMap(fn ($group) => collect($group['users'])->pluck('id'))
            ->all();

        expect($userIds)->toContain($targetUser->id);
    });

    it('rejects access from non-Nodifi platform', function () {
        $this->actor->update(['platform' => Platform::IntroducerPortal->value]);
        $this->actor->refresh();

        $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });

    it('rejects access for users without can_impersonate_users', function () {
        $this->actor->userSetting()->update(['can_impersonate_users' => false]);
        $this->actor->refresh();

        $this
            ->actingAs($this->actor)
            ->getJson(
                route('api.v2.users.impersonation.users'),
                ['referer' => 'localhost'],
            )
            ->assertUnprocessable()
            ->assertJsonValidationErrors('impersonation');
    });
});
