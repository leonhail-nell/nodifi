<?php

declare(strict_types=1);

namespace App\Equifax\Requests;

use App\Equifax\Enums\ReportType;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListEquifaxReportsRequest extends FormRequest implements HasOpenApiSchema, HasPagination
{
    use Paginatable;
    use ResolvesOpenApiParameters;

    public function rules(): array
    {
        return [
            ...$this->paginationRules(),
            'user' => [
                'nullable',
                Rule::exists(User::class, 'id')->where('default_group_id', $this->user()?->default_group_id),
            ],
            'reportType' => [
                'nullable',
                Rule::enum(ReportType::class),
            ],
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
