<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

class NoContentResponse implements Responsable
{
    public function toResponse($request)
    {
        return response()->json(status: Response::HTTP_NO_CONTENT);
    }
}
