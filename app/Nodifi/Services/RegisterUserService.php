<?php

namespace App\Nodifi\Services;

use App\Events\User\Registered;
use App\Http\Helpers\TenantUserHelpers;
use App\Nodifi\Service;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * RegisterUserService Authorisation.
 *
 * This service is unprotected by authorisation (e.g. guests need to be able to use it to create themselves a user)
 * This conflicts with the role assignment of 'users' resource CREATE permissions (ATM only admin roles have this permission)
 * This is because the 'users' resource permission will allow the authorised user to configure users (and user-settings) without restriction (role asignment, user settings (inc b2b) etc)
 * Where this service restricts the user creation to a fixed configuration (b2c users with registered user role (lowest level access))
 * Which gives guests the ability to self register, while restricting what their registered users can actually do, once created.
 */
class RegisterUserService extends Service
{
    protected $name = 'register-user';

    protected User $user;

    protected $dispatchEvent = true;

    /**
     * @throws \Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpException
     */
    protected function runService(): void
    {
        $this
            ->ensureValidPayload()
            ->registerUser()
            ->setResponse();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        Validator::make($this->data('data'), [
            'first-name' => ['required'],
            'last-name' => ['required'],
            'email' => [
                'required',
                'email:rfc',
                Rule::unique(User::class)->where('active', 1),
            ],
            'password' => [
                'required',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
        ])->validate();

        return $this;
    }

    private function registerUser(): self
    {
        $data = $this->data('data');
        $username = TenantUserHelpers::createUsername($data['first-name'], $data['last-name']);

        $this->user = tap(User::make()->forceFill([
            // We need to override the snowflake value that would be generated so
            // that the ID the username is suffixed with matches the models ID.
            'id' => Str::of($username)->afterLast('.')->toString(),
            'username' => $username,
            'password' => Hash::make($data['password']),
            'email' => $data['email'],
            'active' => 1,
        ]), function (User $user) {
            $user->save();

            $user->roles()->sync(['5-1']); // Registered user role

            // Default user settings make this a B2C user
            $user->userSetting()->create([
                'bid' => 0,
                'b2b' => 0,
            ]);

            $user->save();
        });

        Event::dispatch(new Registered($this->user));

        return $this;
    }

    private function setResponse(): void
    {
        $this->responseStatus = Response::HTTP_CREATED;

        $this->responseData = [
            'message' => 'User successfully registered.',
            'data' => [
                'user-id' => $this->user->id,
                'user-username' => $this->user->username,
            ],
        ];
    }
}
