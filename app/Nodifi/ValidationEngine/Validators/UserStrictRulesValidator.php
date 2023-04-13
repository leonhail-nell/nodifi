<?php

namespace App\Nodifi\ValidationEngine\Validators;

use App\Http\Helpers\JsonApi\RequestResource;
use App\User;

class UserStrictRulesValidator extends StrictRulesValidator
{
    public function uniqueActiveEmail(RequestResource $resource)
    {
        $attributes = $resource->attributes();

        if (! isset($attributes['email'])) {
            return;
        }

        $activeEmailDoesntExist = User::where([
            'email' => $attributes['email'],
            'active' => 1,
        ])->doesntExist();

        $this->errorMessage = 'Email is already in use.';
        $this->passed = $activeEmailDoesntExist;
    }

    public function uniqueUsername(RequestResource $resource)
    {
        $attributes = $resource->attributes();

        if (! isset($attributes['username'])) {
            return;
        }

        $usernameDoesntExist = User::where('username', $attributes['username'])->doesntExist();

        $this->errorMessage = 'Username is already in use.';
        $this->passed = $usernameDoesntExist;
    }

    public function passwordIsRequired(RequestResource $resource)
    {
        $attributes = $resource->attributes();

        $this->errorMessage = 'Password is required and must not be empty.';

        if ($resource->requestMethod() == 'create') {
            $this->passed = isset($attributes['password']) && ! empty($attributes['password']);
        } elseif ($resource->requestMethod() == 'update' && array_key_exists('password', $attributes)) {
            $this->passed = ! empty($attributes['password']);
        }
    }
}
