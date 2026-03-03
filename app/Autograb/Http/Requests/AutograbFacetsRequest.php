<?php

declare(strict_types=1);

namespace App\Autograb\Http\Requests;

use App\Autograb\Enums\Facet;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class AutograbFacetsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'facet' => ['required', 'string', Rule::enum(Facet::class)],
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

    public function facet(): Facet
    {
        return Facet::from($this->input('facet'));
    }
}
