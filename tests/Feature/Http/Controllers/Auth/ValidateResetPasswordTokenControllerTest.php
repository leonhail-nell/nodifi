<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\ValidateResetPasswordTokenController;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Http\Response;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('Auth');

describe(ValidateResetPasswordTokenController::class, function () {
    it('returns ok response when token is valid', function () {
        $user = $this->resolveActor('user');

        $token = app(PasswordBroker::class)->createToken($user);

        postJson(route('api.v2.reset-password.validate-token', [
            'email' => $user->email,
            'token' => $token,
        ]))
            ->assertStatus(Response::HTTP_OK);
    });

    it('returns error when token is invalid', function () {
        $user = $this->resolveActor('user');

        postJson(route('api.v2.reset-password.validate-token', [
            'email' => $user->email,
            'token' => 'invalid-token',
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    });

    it('returns error when token does not exist', function () {
        $user = $this->resolveActor('user');

        postJson(route('api.v2.reset-password.validate-token', [
            'email' => $user->email,
            'token' => 'non-existent-token',
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    });

    it('returns error when user does not exist', function () {
        postJson(route('api.v2.reset-password.validate-token', [
            'email' => 'nonexistent@example.com',
            'token' => 'some-token',
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    });

    it('returns error when email is incorrect format', function () {
        postJson(route('api.v2.reset-password.validate-token', [
            'email' => 'abc',
            'token' => 'some-token',
        ]))
            ->assertJsonValidationErrorFor('email');
    });

    it('returns error when email is missing', function () {
        postJson(route('api.v2.reset-password.validate-token', [
            'token' => 'some-token',
        ]))
            ->assertJsonValidationErrorFor('email');
    });

    it('returns error when token is missing', function () {
        $user = $this->resolveActor('user');

        postJson(route('api.v2.reset-password.validate-token', [
            'email' => $user->email,
        ]))
            ->assertJsonValidationErrorFor('token');
    });
});
