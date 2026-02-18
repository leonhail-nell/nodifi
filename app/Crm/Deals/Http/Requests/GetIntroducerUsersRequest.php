<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Requests;

use App\Models\Application\Group;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetIntroducerUsersRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'groupId' => [
                'required',
                'string',
                Rule::exists(Group::class, 'id'),
            ],
        ];
    }
}
