<?php

declare(strict_types=1);

namespace App\Http\Requests\Contracts;

interface HasPagination
{
    public function page(): int;

    public function rowsPerPage(): int;
}
