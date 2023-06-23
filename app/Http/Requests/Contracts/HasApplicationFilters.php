<?php

declare(strict_types=1);

namespace App\Http\Requests\Contracts;

interface HasApplicationFilters
{
    public function nameFilter(): string;

    public function userFilter(): string;
}
