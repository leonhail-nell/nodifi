<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Requests;

use App\Models\Application\Group;
use App\Rules\Ruleset;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class GetActiveDealsRequest extends FormRequest
{
    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            ...Ruleset::accessibleUsers($this->userAccessible),
            'introducerGroupIds' => [
                'sometimes',
                'array',
            ],
            'introducerGroupIds.*' => [
                'required',
                'string',
                Rule::exists(Group::class, 'id'),
            ],
            'groupByIntroducer' => [
                'sometimes',
                'nullable',
                'boolean',
            ],
        ];
    }
}
