<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Helpers\TenantUserHelpers;
use App\Nodifi\Service;
use App\User;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class RegisterUserService extends Service
{
    use ValidatesRequests;

    protected $name = 'register-user';

    protected function runService()
    {
        $this->validate(static::$request, [
            'data.first-name' => ['required'],
            'data.last-name' => ['required'],
            'data.email' => ['required', 'email:rfc', Rule::unique(Resources::getClass('users'), 'email')],
        ]);

        $user = $this->register();

        $this->responseStatus = Response::HTTP_CREATED;
        $this->responseData = [
            'message' => 'User successfully registered.',
            'data' => [
                'user-id' => $user->id,
                'username' => $user->username,
            ],
        ];
    }

    private function register(): User
    {
        $data = $this->data('data');

        return tap(Resources::getModel('users')->create([
            'username' => TenantUserHelpers::createUsername($data['first-name'], $data['last-name']),
            'email' => $data['email'],
            'active' => 1,
        ]), function (User $user) {
            $user->roles()->sync(['5-1']);
            $user->userSetting()->create([
                'bid' => 0,
                'b2b' => 0,
            ]);
            $user->save();
        });
    }
}
