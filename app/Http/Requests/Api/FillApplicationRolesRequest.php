<?php

declare(strict_types=1);

namespace App\Http\Requests\Api;

use App\Models\Application\Application;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FillApplicationRolesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application-guid' => [
                'required',
                'string',
                'uuid',
                Rule::exists(Application::class, 'guid'),
            ],
            'abn' => [
                'required_without:acn',
                'abn',
            ],
            'acn' => [
                'required_without:abn',
                'acn',
            ],
        ];
    }
}
