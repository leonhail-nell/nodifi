<?php

declare(strict_types=1);

namespace App\MyCRM\Responses;

use App\MyCRM\Contracts\CreatedResource;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Response;

class ResourceCreatedResponse implements Responsable
{
    public function __construct(
        protected CreatedResource $resource,
    ) {}

    public function toResponse($request)
    {
        return response()->json([
            'id' => $this->resource->id(),
            'type' => $this->resource->type(),
        ], status: Response::HTTP_CREATED);
    }
}
