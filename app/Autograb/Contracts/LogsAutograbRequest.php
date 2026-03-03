<?php

declare(strict_types=1);

namespace App\Autograb\Contracts;

use App\Autograb\Enums\AutograbRequestType;

interface LogsAutograbRequest
{
    public function requestType(): AutograbRequestType;

    /** @return array<string, mixed> */
    public function loggableData(): array;
}
