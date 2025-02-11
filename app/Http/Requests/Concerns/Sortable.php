<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait Sortable
{
    protected $sortParameter = 'sort';

    protected $sortOrderParameter = 'order';

    abstract protected function sortFields(): array;

    public function sortField(string $default = ''): string
    {
        return $this->input($this->sortParameter, $default);
    }

    public function sortOrder(): string
    {
        return $this->integer($this->sortOrderParameter, 0) > 0 ? 'asc' : 'desc';
    }

    protected function sortingRules(): array
    {
        return [
            $this->sortParameter => [
                'sometimes',
                Rule::in($this->sortFields()),
            ],
            $this->sortOrderParameter => [
                'required_with:sort',
                Rule::in([-1, 0, 1]),
            ],
        ];
    }
}
