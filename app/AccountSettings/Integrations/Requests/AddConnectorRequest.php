<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Requests;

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
    use ResolvesOpenApiSchema;
    use TestsCredentials;

    public function rules(): array
    {
        return [
            'connectorType' => [
                'required',
                Rule::exists('connector_types', 'slug')->where('active', true),
                App::make(SingleConnectorOfType::class),
            ],
            'settings' => [
                'required',
                'array',
            ],
        ];
    }

    public function withValidator($validator)
    {
        $this->testCredentialsWithValidator($validator);
    }

    public function connectorType(): ConnectorType
    {
        return ConnectorType::active()->firstWhere('slug', $this->input('connectorType'));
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
