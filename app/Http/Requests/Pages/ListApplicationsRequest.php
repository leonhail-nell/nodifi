<?php

declare(strict_types=1);

namespace App\Http\Requests\Pages;

use App\Http\Requests\Concerns\FiltersApplications;
use App\Http\Requests\Concerns\Paginatable;
use App\Http\Requests\Concerns\Sortable;
use App\Http\Requests\Contracts\HasApplicationFilters;
use App\Http\Requests\Contracts\HasPagination;
use App\Http\Requests\Contracts\HasSorting;
use App\Rules\UserAccessible;
use Illuminate\Foundation\Http\FormRequest;

abstract class ListApplicationsRequest extends FormRequest implements HasPagination, HasSorting, HasApplicationFilters
{
    use Paginatable;
    use Sortable;
    use FiltersApplications;

    public function __construct(private UserAccessible $userAccessible)
    {
    }

    public function rules(): array
    {
        return $this->paginationRules()
            + $this->sortingRules()
            + $this->filterRules($this->userAccessible);
    }

    protected function sortFields(): array
    {
        return ['created_at', 'updated_at'];
    }
}
