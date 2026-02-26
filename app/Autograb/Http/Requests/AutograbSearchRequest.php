<?php

declare(strict_types=1);

namespace App\Autograb\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class AutograbSearchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'region' => ['sometimes', 'string'],
            'make' => ['sometimes', 'string'],
            'model' => ['sometimes', 'string'],
            'badge' => ['sometimes', 'string'],
            'series' => ['sometimes', 'string'],
            'year' => ['sometimes', 'string'],
            'transmission' => ['sometimes', 'string'],
            'body' => ['sometimes', 'string'],
            'body_style' => ['sometimes', 'string'],
            'fuel' => ['sometimes', 'string'],
            'engine' => ['sometimes', 'string'],
            'wheelbase' => ['sometimes', 'string'],
        ];
    }
}
