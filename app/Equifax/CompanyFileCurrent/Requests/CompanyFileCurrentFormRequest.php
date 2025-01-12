<?php

declare(strict_types=1);

namespace App\Equifax\CompanyFileCurrent\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyFileCurrentFormRequest extends FormRequest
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
