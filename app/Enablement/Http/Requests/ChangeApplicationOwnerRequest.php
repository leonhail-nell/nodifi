<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeApplicationOwnerRequest extends FormRequest
{
    public function __construct(private UserAccessible $userAccessible) {}

    public function rules()
    {
        return [
            'assignTo' => [
                'required',
                'string',
                Rule::exists(User::class, 'id'),
                $this->userAccessible,
            ],
        ];
    }
}
