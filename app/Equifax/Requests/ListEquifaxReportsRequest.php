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
        return [
            ...$this->paginationRules(),
            'dateFrom' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:dateTo',
                'before_or_equal:today',
            ],
            'dateTo' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
                'after_or_equal:dateFrom',
            ],
        ];
    }
}
