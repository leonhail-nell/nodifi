<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use App\Crm\Enums\TaggedRole;
use App\Models\Crm\Organisation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BulkEditOrganisationsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'organisations' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'organisations.*' => [
                'required',
                'string',
                Rule::exists(Organisation::class, 'id'),
            ],
            'addRoles' => [
                'nullable',
                'array',
            ],
            'addRoles.*' => [
                'required',
                Rule::enum(TaggedRole::class),
            ],
            'removeRoles' => [
                'nullable',
                'array',
            ],
            'removeRoles.*' => [
                'required',
                Rule::enum(TaggedRole::class),
            ],
        ];
    }
}
