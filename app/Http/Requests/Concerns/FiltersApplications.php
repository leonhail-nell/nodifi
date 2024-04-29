<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use App\Enums\Applications\ApplicationList;
use App\Rules\UserAccessible;
use Illuminate\Validation\Rule;

trait FiltersApplications
{
    public function filterRules(UserAccessible $userAccessible): array
    {
        return [
            'filter' => [
                'sometimes',
                'nullable',
                'string',
                'max:256',
            ],
            'user' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                $userAccessible,
            ],
            'type' => [
                'sometimes',
                'nullable',
                Rule::enum(ApplicationList::class),
            ],
        ];
    }

    public function nameFilter(): string
    {
        return (string) $this->string('filter', '');
    }

    public function userFilter(): string
    {
        return (string) $this->string('user', '');
    }

    public function typeFilter(): ?ApplicationList
    {
        return $this->enum('type', ApplicationList::class);
    }
}
