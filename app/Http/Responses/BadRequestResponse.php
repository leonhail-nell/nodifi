<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

class BadRequestResponse implements Responsable
{
    public function __construct(
        protected string $message,
    ) {}

    public function toResponse($request)
    {
        return response()->json([
            'error' => $this->message,
        ], status: Response::HTTP_BAD_REQUEST);
    }
}
