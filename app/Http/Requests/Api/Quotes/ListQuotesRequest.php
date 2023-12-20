<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Quotes;

use App\Http\Requests\Pages\ListApplicationsRequest;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\UserAccessible;
use Illuminate\Validation\Rule;

class ListQuotesRequest extends ListApplicationsRequest implements HasOpenApiSchema
{
    use ResolvesOpenApiParameters;

    public function __construct(private UserAccessible $userAccessible)
    {
    }

    public function rules(): array
    {
        return [
            'template' => [
                'sometimes',
                'integer',
                Rule::in([1, 0]),
            ]]
            + $this->paginationRules()
            + $this->sortingRules()
            + $this->filterRules($this->userAccessible);
    }
}
