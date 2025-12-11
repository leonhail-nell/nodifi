<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateCollectionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
            ],
            'groupSummary' => [
                'present',
                'nullable',
                'string',
            ],
        ];
    }
}
