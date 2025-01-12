<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Http\Requests\Concerns\FiltersApplications;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Http\Requests\Contracts\HasPagination;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListReferralsRequest extends FormRequest implements HasApplicationFilters, HasPagination
{
    use FiltersApplications;
    use Paginatable;

    public function rules(): array
    {
        return [
            'statuses' => [
                'nullable',
                'array',
                Rule::in(ApplicationStatus::toValues()),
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
            ],
            ...$this->paginationRules(),
            ...$this->filterRules(new UserAccessible($this)),
        ];
    }
}
