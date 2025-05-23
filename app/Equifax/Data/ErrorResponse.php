<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Equifax\Enums\ErrorType;

abstract class ErrorResponse
{
    public function __construct(
        public ErrorType $title,
        public string $message,
        public int $code,
    ) {}
}
