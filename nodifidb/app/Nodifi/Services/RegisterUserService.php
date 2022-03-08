<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\Nodifi\Service;
use App\Rules\Password;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RegisterUserService extends Service
{
    protected $name = 'register-user';

    protected User $user;

    /**
     * @throws \Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpException
     */
    protected function runService(): void
    {
        $this
            ->ensureAuthorisedRegistration()
            ->ensureValidPayload()
            ->registerUser()
            ->setResponse();
    }

    /**
     * RegisterUserService Authorisation.
     *
     * This service is unprotected by authorisation (e.g. guests need to be able to use it to create themselves a user)
     * This conflicts with the role assignment of 'users' resource CREATE permissions (ATM only admin roles have this permission)
     * This is because the 'users' resource permission will allow the authorised user to configure users (and user-settings) without restriction (role asignment, user settings (inc b2b) etc)
     * Where this service restricts the user creation to a fixed configuration (b2c users with registered user role (lowest level access))
     * Which gives guests the ability to self register, while restricting what their registered users can actually do, once created.
     */
    private function ensureAuthorisedRegistration(): self
    {
        return $this;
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
                Rule::unique(Resources::getClass('users'))->where('active', 1),
            ],
            'password' => ['required', new Password],
        ])->validate();

        return $this;
    }

    private function registerUser(): self
    {
        $data = $this->data('data');

        $this->user = tap(Resources::getModel('users')->create([
            'username' => TenantUserHelpers::createUsername($data['first-name'], $data['last-name']),
            'password' => Hash::make($data['password']),
            'email' => $data['email'],
            'active' => 1,
        ]), function (User $user) {
            $user->roles()->sync(['5-1']); // Registered user role

            // Default user settings make this a B2C user
            $user->userSetting()->create([
                'bid' => 0,
                'b2b' => 0,
            ]);

            $user->save();
        });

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
