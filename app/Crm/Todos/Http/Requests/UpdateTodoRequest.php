<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateTodoRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'completed' => [
                'required',
                'boolean',
            ],
        ];
    }
}
