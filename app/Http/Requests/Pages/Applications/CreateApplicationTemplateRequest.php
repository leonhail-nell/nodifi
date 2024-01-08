<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Nodifi\Enum\Values\ApplicationType;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;

class CreateApplicationTemplateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'group_id' => [
                'string',
                'required',
            ],
            'owner_user_id' => [
                'string',
                'required',
            ],
            'template' => [
                new AcceptedEnum(ApplicationType::class),
                'required',
            ],
        ];
    }
}
