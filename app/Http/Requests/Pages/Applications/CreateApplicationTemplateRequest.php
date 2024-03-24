<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Models\Application\Group;
use App\Nodifi\Enum\Values\ApplicationType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateApplicationTemplateRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function rules()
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
