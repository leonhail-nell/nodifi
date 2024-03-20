<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Nodifi\Enum\RoleName;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class EnableGroupEquifaxReportingRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function authorize(): bool
    {
        if ($this->user()->hasRole(RoleName::Admin)) {
            return false;
        }

        return $this->user()->can('update', $this->user()->defaultGroup);
    }
}
