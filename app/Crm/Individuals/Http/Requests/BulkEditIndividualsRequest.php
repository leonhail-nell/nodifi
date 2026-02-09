<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use App\Crm\Enums\TaggedRole;
use App\Models\Crm\Individual;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class BulkEditIndividualsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'individuals' => [
                'required',
                'array',
                'min:1',
                'max:100',
            ],
            'individuals.*' => [
                'required',
                'string',
                Rule::exists(Individual::class, 'id'),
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
