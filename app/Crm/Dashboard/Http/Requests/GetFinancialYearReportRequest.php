<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Requests;

use App\Crm\Dashboard\Concerns\FiltersIntroducerGroups;
use App\Rules\Ruleset;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;

final class GetFinancialYearReportRequest extends FormRequest
{
    use FiltersIntroducerGroups;

    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            ...Ruleset::accessibleUsers($this->userAccessible),
            ...Ruleset::introducerGroups(),
            'groupByIntroducer' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
        ];
    }
}
