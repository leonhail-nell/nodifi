<?php

declare(strict_types=1);

namespace App\Equifax\BeneficialOwner\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BeneficialOwnerFormRequest extends FormRequest
{
    public function rules()
    {
        return [
            'acn' => [
                'required',
                'string',
                'acn',
            ],
        ];
    }
}
