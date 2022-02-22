<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\JsonApi\V1\Users\Authorizer;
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
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureAuthorisedRegistration(): self
    {
        (new Authorizer)->create('users', static::$request);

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

        $this->user = Resources::getModel('users')->create([
            'username' => TenantUserHelpers::createUsername($data['first-name'], $data['last-name']),
            'password' => Hash::make($data['password']),
            'email' => $data['email'],
            'active' => 1,
        ]);

        $this->user->roles()->sync(['5-1']); // Registered user role

        // Default user settings make this a B2C user
        $this->user->userSetting()->create([
            'bid' => 0,
            'b2b' => 0,
        ]);

        $this->user->save();

        return $this;
    }

    private function setResponse(): void
    {
        $this->responseStatus = Response::HTTP_CREATED;

        $this->responseData = [
            'message' => 'User successfully registered.',
            'data' => [
                'user-id' => $this->user->id,
                'username' => $this->user->username,
            ],
        ];
    }
}
