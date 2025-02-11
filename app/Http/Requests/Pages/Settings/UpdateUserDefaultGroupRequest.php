<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Settings;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use App\Models\Application\Group;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserDefaultGroupRequest extends FormRequest
{
    use AuthorizesAfterValidation;

    public function authorizeValidated(): bool
    {
        return $this->user()->can('view', [
            Group::class,
            Group::find($this->default_group_id),
        ]);
    }

    public function rules(): array
    {
        return [
            'default_group_id' => [
                'required',
                'integer',
                Rule::exists('groups', 'id'),
            ],
            'with_notification' => [
                'boolean',
                'sometimes',
            ],
        ];
    }
}
