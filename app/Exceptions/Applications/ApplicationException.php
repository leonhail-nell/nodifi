<?php

declare(strict_types=1);

namespace App\Exceptions\Applications;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

abstract class ApplicationException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly int $statusCode = 500,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function render(Request $request): JsonResponse
    {
        return response()->json(['message' => $this->getMessage()], $this->statusCode);
    }
}
