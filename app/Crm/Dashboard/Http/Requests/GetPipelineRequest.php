<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Http\Requests;

use App\Crm\Dashboard\Concerns\FiltersIntroducerGroups;
use App\Rules\Ruleset;
use App\Rules\UserAccessible;
use App\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;

final class GetPipelineRequest extends FormRequest
{
    use FiltersIntroducerGroups;

    public function __construct(private UserAccessible $userAccessible) {}

    public function rules(): array
    {
        return [
            'lastMonth' => [
                'sometimes',
                'boolean',
            ],
            ...Ruleset::accessibleUsers($this->userAccessible),
            ...Ruleset::introducerGroups(),
        ];
    }

    /**
     * @return \Illuminate\Support\Collection<\App\User>
     */
    public function users(): Collection
    {
        return once(fn () => $this->filled('userIds')
            ? User::findMany($this->collect('userIds'))
            : collect()
        );
    }
}
