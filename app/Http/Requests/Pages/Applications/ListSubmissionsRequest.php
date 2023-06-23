<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages\Applications;

use App\Http\Requests\Concerns\FiltersApplications;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Http\Requests\Contracts\HasSorting;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;

class ListSubmissionsRequest extends FormRequest implements HasSorting, HasApplicationFilters
{
    use Sortable;
    use FiltersApplications;

    protected $redirectRoute = 'inertia.applications.submissions';

    public function __construct(private UserAccessible $userAccessible)
    {
    }

    public function rules(): array
    {
        return $this->sortingRules()
            + $this->filterRules($this->userAccessible)
            + [
                'review' => [
                    'sometimes',
                    'integer',
                ],
                'submitted' => [
                    'sometimes',
                    'integer',
                ],
                'approved' => [
                    'sometimes',
                    'integer',
                ],
                'committed' => [
                    'sometimes',
                    'integer',
                ],
            ];
    }

    protected function sortFields(): array
    {
        return [];
    }
}
