<?php

declare(strict_types=1);

namespace App\ApplicationForms\RoleTree\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSpvRequest extends FormRequest
{
    public function rules()
    {
        return [
            'purpose' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
