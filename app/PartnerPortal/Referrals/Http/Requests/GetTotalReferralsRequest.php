<?php

declare(strict_types=1);

namespace App\PartnerPortal\Referrals\Http\Requests;

use App\Http\Requests\Concerns\FiltersApplications;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Models\Application\ReferralHub;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\PartnerPortal\Referrals\Enums\Interval;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetTotalReferralsRequest extends FormRequest implements HasOpenApiSchema, HasApplicationFilters
{
    use FiltersApplications;
    use ResolvesOpenApiSchema;

    public function rules()
    {
        return [
            'referralHub' => [
                'nullable',
                Rule::exists(ReferralHub::class, 'id'),
            ],
            'interval' => [
                'nullable',
                Rule::enum(Interval::class),
            ],
            ...$this->filterRules(new UserAccessible($this)),
        ];
    }
}
