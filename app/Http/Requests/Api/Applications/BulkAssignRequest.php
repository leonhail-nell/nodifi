<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use App\Models\Application\Application;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BulkAssignRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'applications' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'applications.*' => [
                'required',
                'string',
                Rule::exists(Application::class, 'guid'),
            ],
            'owner_user_id' => [
                'required',
                'string',
                'exists:users,id',
                new UserAccessible($this),
            ],
        ];
    }
}
