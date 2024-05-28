<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class DeleteConnectorRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        // Authorize if the connector is owned by user, or the user
        // has the read all users permission.
        return $this->user()->is($this->connector->owner)
            || $this->user()->hasPermission('read', 'users', 'all');
    }

    public function rules(): array
    {
        return [];
    }
}
