<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Http\Requests\Concerns\FiltersApplications;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Http\Requests\Contracts\HasPagination;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\OpenApi\Concerns\ResolvesOpenApiParameters;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\Rules\AcceptedEnum;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListReferralsRequest extends FormRequest implements HasPagination, HasApplicationFilters, HasOpenApiSchema
{
    use Paginatable;
    use FiltersApplications;
    use ResolvesOpenApiParameters;

    private UserAccessible $userAccessible;

    public function __construct()
    {
        $this->userAccessible = app(UserAccessible::class);
    }

    public function rules(): array
    {
        return [
            'status' => [
                'nullable',
                new AcceptedEnum(ApplicationStatus::class),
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
            'referralHub' => [
                'nullable',
                Rule::exists(ReferralHub::class, 'id'),
            ]]
            + $this->paginationRules()
            + $this->filterRules($this->userAccessible);
    }
}
