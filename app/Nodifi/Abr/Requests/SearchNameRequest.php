<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class SearchNameRequest extends FormRequest implements HasOpenApiSchema
{
    use Paginatable;
    use ResolvesOpenApiSchema;

    public function rules(): array
    {
        return [
            'searchTerm' => [
                'nullable',
                'string',
            ],
            'status' => [
                'nullable',
                'string',
            ],
            'state' => [
                'nullable',
                'string',
            ],
            'postcode' => [
                'nullable',
                'string',
            ],
            ...$this->paginationRules(),
        ];
    }
}
