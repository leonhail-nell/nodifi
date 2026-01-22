<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class GetAvailableMarketingTagsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],
        ];
    }
}
