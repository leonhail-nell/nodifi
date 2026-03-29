<?php

declare(strict_types=1);

namespace App\Crm\Http\Requests;

use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;

final class ChangeOwnerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'ownerId' => [
                'required',
                'string',
                new UserAccessible($this),
            ],
        ];
    }

    public function newOwner(): User
    {
        return User::findOrFail($this->string('ownerId')->value());
    }
}
