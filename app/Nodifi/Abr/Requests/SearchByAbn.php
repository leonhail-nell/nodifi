<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Nodifi\Abr\Responses\AbnSearchResponse;
use Saloon\Contracts\Response;

final class SearchByAbn extends SearchByNumber
{
    public function resolveEndpoint(): string
    {
        return '/SearchByABNv202001';
    }

    public function createDtoFromResponse(Response $response): AbnSearchResponse
    {
        return AbnSearchResponse::fromAbr($response);
    }
}
