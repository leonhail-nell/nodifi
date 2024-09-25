<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Requests;

use App\Nodifi\Abr\Responses\AcnSearchResponse;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Request;

final class SearchByAcn extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly string $searchTerm = '',
    ) {}

    public function resolveEndpoint(): string
    {
        return '/SearchByASICv201408';
    }

    public function createDtoFromResponse(Response $response): AcnSearchResponse
    {
        return AcnSearchResponse::fromAbr($response);
    }

    public function defaultQuery(): array
    {
        return [
            'searchString' => $this->searchTerm,
            'includeHistoricalDetails' => 'Y',
        ];
    }
}
