<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Quotes;

use App\Enums\LenderSlug;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class GenerateQuotePDFRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lenders' => [
                'required',
                'array',
            ],
            'lenders.*' => [new Enum(LenderSlug::class)],
        ];
    }
}
