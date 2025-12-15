<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetDuplicatesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'abn' => [
                'nullable',
                'string',
                'size:11',
            ],
            'acn' => [
                'nullable',
                'string',
                'size:9',
            ],
            'legalName' => [
                'nullable',
                'string',
                'max:255',
            ],
            'businessName' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
