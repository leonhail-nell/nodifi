<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Requests;

use App\Http\Requests\Concerns\AuthorizesAfterValidation;
use App\Http\Requests\Concerns\TestsCredentials;
use App\Models\Application\ConnectorType;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\SingleConnectorOfType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\App;
use Illuminate\Validation\Rule;

class AddConnectorRequest extends FormRequest implements HasOpenApiSchema
{
    use AuthorizesAfterValidation;
    use TestsCredentials;
    use ResolvesOpenApiSchema;

    public function authorizeValidated()
    {
        // Authorize if the connector(s) are owned by user, or the user
        // has the read all users permission.
        return $this->user()->id === $this->input('users.0')
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules(): array
    {
        return [
            'connector-type' => [
                'required',
                Rule::exists('connector_types', 'slug'),
                App::make(SingleConnectorOfType::class),
            ],
            'settings' => [
                'required',
                'array',
            ],
            'users' => [
                'required',
                'array',
                'size:1',
                Rule::exists('users', 'id')->where('active', '1'),
            ],
            'users.*' => [
                'integer',
            ],
        ];
    }

    public function withValidator($validator)
    {
        $this->authorizeWithValidator($validator);

        $this->testCredentialsWithValidator($validator);
    }

    public function connectorType(): ConnectorType
    {
        return ConnectorType::active()->firstWhere('slug', $this->input('connector-type'));
    }

    private function credentialsSettings(): array
    {
        return $this->input('settings');
    }

    private function credentialsConnectorType(): ConnectorType
    {
        return $this->connectorType();
    }
}
