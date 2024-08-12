<?php

declare(strict_types=1);

namespace Tests\Feature\Controllers;

use App\Enums\ApiGroup;
use App\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Fortify\Http\Controllers\PasswordController;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

beforeEach(function () {
    $this->user = User::factory()->create([
        'username' => 'test.user',
        'active' => true,
        'password' => Hash::make('secret'),
    ]);
});

describe(PasswordController::class, function () {
    it('can update users password', function () {
        postJson(
            uri: route('api.v2.users.password.update'),
            data: [
                'current_password' => 'secret',
                'password' => 'newPassword1234!',
                'password_confirmation' => 'newPassword1234!',
            ],
            headers: $this->authenticateAs($this->user),
        )->assertOk();
    });

    it('throws an error if password is empty', function () {
        postJson(
            uri: route('api.v2.users.password.update'),
            data: [
                'current_password' => 'secret',
                'password' => '',
                'password_confirmation' => '',
            ],
            headers: $this->authenticateAs($this->user),
        )
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message.0', 'The password field is required.');
    });

    it('throws an error if current password is invalid', function () {
        postJson(
            uri: route('api.v2.users.password.update'),
            data: [
                'current_password' => 'test123',
                'password' => 'newPassword',
                'password_confirmation' => 'newPassword',
            ],
            headers: $this->authenticateAs($this->user),
        )
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message.0', 'The provided password does not match your current password.');
    });

    it('throws an error if new password is invalid', function () {
        postJson(
            uri: route('api.v2.users.password.update'),
            data: [
                'current_password' => 'secret',
                'password' => 'cha',
                'password_confirmation' => 'cha',
            ],
            headers: $this->authenticateAs($this->user),
        )
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message.0', 'The password must be at least 12 characters.');
    });

    it('throws an error if new password and confirmed password does not match', function () {
        postJson(
            uri: route('api.v2.users.password.update'),
            data: [
                'current_password' => 'secret',
                'password' => 'newPassword12345!',
                'password_confirmation' => 'testPassword45678!',
            ],
            headers: $this->authenticateAs($this->user),
        )
            ->assertJsonPath('status', 'error')
            ->assertJsonPath('message.0', 'The password confirmation does not match.');
    });
});
