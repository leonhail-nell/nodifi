<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class ListEquifaxReportsRequest extends FormRequest implements HasPagination, HasOpenApiSchema
{
    use Paginatable;
    use ResolvesOpenApiParameters;

    public function rules(): array
    {
        return $this->paginationRules();
    }
}
