<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

trait Paginatable
{
    protected $pageParameter = 'page';

    protected $rowsPerPageParameter = 'per_page';

    protected $defaultRowsPerPage = 15;

    public function page(): int
    {
        return $this->integer($this->pageParameter, 1);
    }

    public function rowsPerPage(?int $defaultRowsPerPage = null): int
    {
        return $this->integer($this->rowsPerPageParameter, $defaultRowsPerPage ?: $this->defaultRowsPerPage);
    }

    protected function paginationRules(): array
    {
        return [
            $this->pageParameter => [
                'sometimes',
                'integer',
            ],
            $this->rowsPerPageParameter => [
                'sometimes',
                'integer',
            ],
        ];
    }
}
