<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\TestsCredentials;
use App\Models\Application\ConnectorType;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConnectorRequest extends FormRequest
{
    use TestsCredentials;

    public function authorize(): bool
    {
        // Authorize if the connector is owned by user, or the user
        // has the read all users permission.
        return (string) $this->user()->id === (string) $this->connector->owner->id
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules(): array
    {
        return [
            'settings' => [
                'required',
                'array',
            ],
        ];
    }

    private function credentialsSettings(): array
    {
        return $this->input('settings');
    }

    private function credentialsConnectorType(): ConnectorType
    {
        return $this->connector->type;
    }
}
