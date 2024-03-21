<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class ShowEquifaxReportRequest extends FormRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function authorize(): bool
    {
        return $this->user()->can('view', $this->equifax);
    }

    public function rules(): array
    {
        return [];
    }
}
