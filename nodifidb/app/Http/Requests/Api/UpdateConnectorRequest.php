<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConnectorRequest extends FormRequest
{
    public function authorize()
    {
        // Authorize if the connector is owned by user, or the user
        // has the read all users permission.
        return (string) $this->user()->id === (string) $this->connector->owner->id
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules()
    {
        return [
            'settings' => [
                'required',
                'array',
            ],
        ];
    }
}
