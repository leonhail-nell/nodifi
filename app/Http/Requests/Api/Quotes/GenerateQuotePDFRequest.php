<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Quotes;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateQuotePDFRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lenders' => [
                'required',
                'array',
            ],
            'lenders.*' => Rule::exists('lender_quote_algorithms', 'slug'),
        ];
    }
}
