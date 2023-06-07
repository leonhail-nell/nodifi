<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

trait HasPagination
{
    protected $pageParameter = 'page';

    protected $perPageParameter = 'per_page';

    protected $defaultPerPage = 15;

    protected function paginationRules(): array
    {
        return [
            $this->pageParameter => [
                'sometimes',
                'integer',
            ],
            $this->perPageParameter => [
                'sometimes',
                'integer',
            ],
        ];
    }

    public function page(): int
    {
        return intval($this->input($this->pageParameter, 1));
    }

    public function perPage(): int
    {
        return intval($this->input($this->perPageParameter, $this->defaultPerPage));
    }
}
