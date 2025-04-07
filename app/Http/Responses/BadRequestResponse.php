<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;
use InvalidArgumentException;
use Throwable;

class BadRequestResponse extends InvalidArgumentException implements Responsable
{
    public function __construct(
        protected $message,
        int $code = Response::HTTP_BAD_REQUEST,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function inactiveOrMissingMyCrmReference(): self
    {
        return new self('Unable to sync entity. Owner is inactive or does not have a MyCRM Reference.');
    }

    public function toResponse($request)
    {
        return response()->json([
            'error' => $this->message,
        ], status: Response::HTTP_BAD_REQUEST);
    }
}
