<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Requests;

use App\Http\Requests\Concerns\TestsCredentials;
use App\Models\Application\ConnectorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class UpdateConnectorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;
    use TestsCredentials;

    public function authorize(): bool
    {
        // Authorize if the connector is owned by user, or the user
        // has the read all users permission.
        return $this->user()->is($this->connector->owner)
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
