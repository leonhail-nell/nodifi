<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Rules\AcceptedEnum;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateApplicationTemplateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'group_id' => [
                'string',
                'required',
                Rule::exists(Group::class, 'id'),
            ],
            'owner_user_id' => [
                'string',
                'required',
                Rule::exists(User::class, 'id'),
            ],
            'template' => [
                new AcceptedEnum(ApplicationType::class),
                'required',
            ],
        ];
    }
}
