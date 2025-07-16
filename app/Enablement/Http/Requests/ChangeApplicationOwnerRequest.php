<?php

declare(strict_types=1);

namespace App\Enablement\Http\Requests;

use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeApplicationOwnerRequest extends FormRequest
{
    public function rules()
    {
        return [
            'assignTo' => [
                'required',
                'string',
                Rule::exists(User::class, 'id'),
                function ($attribute, $value, $fail) {
                    $user = $this->authenticatedUser();

                    match (true) {
                        $user->id === $value && ! $user->canSelectForOwn() => $fail('You cannot assign the application to yourself.'),
                        ! $user->canSelectForOther($value) => $fail('You are unable to update the application with this user as the owner.'),
                        default => null,
                    };
                },
            ],
        ];
    }
}
