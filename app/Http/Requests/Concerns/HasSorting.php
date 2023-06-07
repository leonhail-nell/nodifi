<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait HasSorting
{
    protected $sortParameter = 'sort';

    protected $sortOrderParameter = 'order';

    protected array $sortFields = [];

    protected function sortingRules(): array
    {
        return [
            $this->sortParameter => [
                'sometimes',
                Rule::in($this->sortFields),
            ],
            $this->sortOrderParameter => [
                'required_with:sort',
                Rule::in(-1, 0, 1),
            ],
        ];
    }

    public function sortField(string $default = ''): string
    {
        return $this->input($this->sortParameter, $default);
    }

    public function sortOrder(): string
    {
        return $this->input($this->sortOrderParameter, 0) > 0 ? 'asc' : 'desc';
    }
}
