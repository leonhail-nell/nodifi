<?php

declare(strict_types=1);

namespace App\Autograb\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AutograbFacetsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'facet' => ['required', 'string', Rule::in([
                'year', 'make', 'model', 'badge', 'series',
                'transmission', 'body', 'body_style', 'fuel', 'engine', 'wheelbase',
            ])],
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
