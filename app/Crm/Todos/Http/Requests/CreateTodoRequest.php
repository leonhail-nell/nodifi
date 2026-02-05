<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class CreateTodoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'text' => [
                'required',
                'string',
                'max:1000',
            ],
        ];
    }
}
