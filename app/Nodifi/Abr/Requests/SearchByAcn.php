<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Nodifi\Abr\Responses\AcnSearchResponse;
use Saloon\Contracts\Response;

final class SearchByAcn extends SearchByNumber
{
    public function resolveEndpoint(): string
    {
        return '/SearchByASICv201408';
    }

    public function createDtoFromResponse(Response $response): AcnSearchResponse
    {
        return AcnSearchResponse::fromAbr($response);
    }
}
