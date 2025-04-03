<?php

declare(strict_types=1);

namespace App\MyCRM\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;
use Saloon\Http\Response;

class MyCrmRequestException extends RuntimeException
{
    public static function fromSaloonResponse(Response $response): self
    {
        return new self(
            sprintf('%s: %s', $response->json('title'), $response->json('detail')),
            $response->status()
        );
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
        ], $this->code);
    }
}
