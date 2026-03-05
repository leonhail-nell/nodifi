<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Requests;

use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetActiveDealsRequest extends FormRequest
{
    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            'userIds' => [
                'sometimes',
                'array',
            ],
            'userIds.*' => [
                'string',
                Rule::exists(User::class, 'id'),
                $this->userAccessible,
            ],
        ];
    }
}
