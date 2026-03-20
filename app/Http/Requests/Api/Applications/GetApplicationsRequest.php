<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Applications;

use App\Crm\Deals\Enum\DealListView;
use App\Enums\Applications\ListProduct;
use App\Enums\Applications\ListStatus;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasPagination;
use App\Http\Requests\Contracts\HasSorting;
use App\Models\Application\Lender;
use App\Rules\UserAccessible;
use App\User;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

final class GetApplicationsRequest extends FormRequest implements HasPagination, HasSorting
{
    use Paginatable;
    use Sortable;

    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            'filter' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ownerUserFilter' => [
                'nullable',
                'array',
            ],
            'ownerUserFilter.*' => [
                'string',
                Rule::exists(User::class, 'id'),
                $this->userAccessible,
            ],
            'product' => [
                'nullable',
                'array',
            ],
            'product.*' => [
                Rule::enum(ListProduct::class),
            ],
            'statuses' => [
                'nullable',
                'array',
            ],
            'statuses.*' => [
                Rule::enum(ListStatus::class),
            ],
            'lenders' => [
                'nullable',
                'array',
                Rule::exists(Lender::class, 'id'),
            ],
            'requiredLoanAmountMin' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'requiredLoanAmountMax' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::when($this->filled('requiredLoanAmountMin'), 'gte:requiredLoanAmountMin'),
            ],
            'dateFrom' => [
                'nullable',
                'before_or_equal:today',
            ],
            'dateTo' => [
                'nullable',
                'before_or_equal:today',
                Rule::when($this->filled('dateFrom'), 'after_or_equal:dateFrom'),
            ],
            'view' => [
                'nullable',
                'string',
                Rule::enum(DealListView::class),
            ],
            ...$this->paginationRules(),
            ...$this->sortingRules(),
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors()->toArray();

        // Transforms "products.0.name" => ["Error"]
        // into ["products" => [0 => ["name" => ["Error"]]]]
        $nestedErrors = Arr::undot($errors);

        throw new HttpResponseException(response()->json([
            'errors' => $nestedErrors,
        ], 422));
    }

    protected function sortFields(): array
    {
        return [
            'name',
            'created_at',
            'updated_at',
            'settlement_date',
            'enquiry_amount',
            'number_of_attempts',
            'lead_purpose',
            'total_commission_ex_gst',
            'state',
            'status',
            'stage',
            'lender',
            'required_loan_amount',
            'owner',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'dateFrom' => $this->filled('dateFrom') ? $this->localDate('dateFrom') : null,
            'dateTo' => $this->filled('dateTo') ? $this->localDate('dateTo') : null,
        ]);
    }
}
