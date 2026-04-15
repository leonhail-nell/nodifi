<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Requests;

use App\Crm\Dashboard\Concerns\FiltersBrokers;
use App\Crm\Dashboard\Concerns\FiltersIntroducerGroups;
use App\Rules\Ruleset;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;

final class GetDealOverviewRequest extends FormRequest
{
    use FiltersBrokers;
    use FiltersIntroducerGroups;

    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            ...Ruleset::accessibleUsers($this->userAccessible),
            ...Ruleset::dateRange(),
            ...Ruleset::introducerGroups(),
            'groupByIntroducer' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
        ];
    }
}
