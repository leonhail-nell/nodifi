<?php

declare(strict_types=1);

namespace App\ApplicationForms\Feasibility\Requests;

use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasPagination;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use Illuminate\Foundation\Http\FormRequest;

class GetBusinessCalculatorRequest extends FormRequest implements HasOpenApiSchema, HasPagination
{
    use Paginatable;
    use ResolvesOpenApiParameters;
}
