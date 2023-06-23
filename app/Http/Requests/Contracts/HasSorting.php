<?php

declare(strict_types=1);

namespace App\Http\Requests\Contracts;

interface HasSorting
{
    public function sortField(string $default = ''): string;

    public function sortOrder(): string;
}
