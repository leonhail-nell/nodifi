<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListConnectorRequest extends FormRequest
{
    use AuthorizesAfterValidation;

    public function authorizeValidated()
    {
        // Authorize if the connector is owned by user, or the user
        // has the read all users permission.
        return (string) $this->user()->id === (string) $this->input('users.0')
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules(): array
    {
        return [
            'users' => [
                'required',
                'array',
                'size:1',
                Rule::exists('users', 'id'),
            ],
            'users.*' => [
                'integer',
            ],
        ];
    }
}
